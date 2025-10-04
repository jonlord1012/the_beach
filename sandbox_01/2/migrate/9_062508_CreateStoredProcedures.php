<?php
// app/Database/Migrations/2025-10-03-062508_CreateStoredProcedures.php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateStoredProcedures extends Migration
{
    public function up()
    {
        // Store the original SQL mode
        $this->db->query("SET @OLD_SQL_MODE = @@SQL_MODE");
        $this->db->query("SET SQL_MODE = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_AUTO_CREATE_USER,NO_ENGINE_SUBSTITUTION'");
        
        // Drop procedures if they exist
        $this->db->query("DROP PROCEDURE IF EXISTS sp_add_to_journal_cart");
        $this->db->query("DROP PROCEDURE IF EXISTS sp_check_user_permission");
        $this->db->query("DROP PROCEDURE IF EXISTS sp_clear_journal_cart");
        $this->db->query("DROP PROCEDURE IF EXISTS sp_get_user_menu");
        $this->db->query("DROP PROCEDURE IF EXISTS sp_post_journal_cart");
        $this->db->query("DROP PROCEDURE IF EXISTS sp_record_general_journal");
        $this->db->query("DROP PROCEDURE IF EXISTS sp_reverse_transaction");

        // Create stored procedures
        $procedures = [
            // sp_add_to_journal_cart
            "CREATE PROCEDURE sp_add_to_journal_cart(
                IN p_user_id INT,
                IN p_type ENUM('debit', 'credit'),
                IN p_account_id INT,
                IN p_amount DECIMAL(15,2),
                IN p_transaction_date DATE,
                IN p_description TEXT,
                IN p_reference_id VARCHAR(50)
            )
            BEGIN
                INSERT INTO `journal_temp` (`user_id`, `type`, `account_id`, `amount`, `transaction_date`, `description`, `reference_id`)
                VALUES (p_user_id, p_type, p_account_id, p_amount, p_transaction_date, p_description, p_reference_id);
                SELECT LAST_INSERT_ID() AS new_temp_id;
            END",

            // sp_clear_journal_cart
            "CREATE PROCEDURE sp_clear_journal_cart(IN p_user_id INT)
            BEGIN
                DELETE FROM journal_temp WHERE user_id = p_user_id;
            END",

            // sp_get_user_menu
            "CREATE PROCEDURE sp_get_user_menu(IN p_user_id INT)
            BEGIN
                SELECT 
                    mg.name as group_name,
                    mg.icon as group_icon,
                    mi.id,
                    mi.parent_id,
                    mi.name,
                    mi.url,
                    mi.icon,
                    mi.order_number
                FROM menu_items mi
                INNER JOIN menu_groups mg ON mg.id = mi.menu_group_id
                INNER JOIN group_menu_access gma ON gma.menu_item_id = mi.id
                INNER JOIN auth_groups_users agu ON agu.`group` = gma.group_name
                WHERE agu.user_id = p_user_id 
                AND mi.is_active = TRUE 
                AND mg.is_active = TRUE
                AND gma.can_access = TRUE
                ORDER BY mg.order_number, mi.order_number;
            END",

            // sp_post_journal_cart
            "CREATE PROCEDURE sp_post_journal_cart(IN p_user_id INT)
            BEGIN
                DECLARE v_total_debit DECIMAL(15,2) DEFAULT 0;
                DECLARE v_total_credit DECIMAL(15,2) DEFAULT 0;
                DECLARE v_reference_id VARCHAR(50);
                DECLARE v_transaction_date DATE;
                DECLARE v_description TEXT;

                SELECT reference_id, transaction_date, description INTO v_reference_id, v_transaction_date, v_description
                FROM journal_temp WHERE user_id = p_user_id LIMIT 1;

                SELECT 
                    SUM(CASE WHEN `type` = 'debit' THEN amount ELSE 0 END),
                    SUM(CASE WHEN `type` = 'credit' THEN amount ELSE 0 END)
                INTO v_total_debit, v_total_credit
                FROM journal_temp WHERE user_id = p_user_id;

                START TRANSACTION;

                IF v_total_debit = v_total_credit AND v_total_debit > 0 THEN
                    DROP TEMPORARY TABLE IF EXISTS `tmp_journal_entries`;
                    CREATE TEMPORARY TABLE `tmp_journal_entries` (
                      `account_id` INT(11) NOT NULL,
                      `debit` DECIMAL(15,2) NOT NULL DEFAULT 0.00,
                      `credit` DECIMAL(15,2) NOT NULL DEFAULT 0.00
                    );

                    INSERT INTO tmp_journal_entries (account_id, debit, credit)
                    SELECT 
                        account_id,
                        CASE WHEN `type` = 'debit' THEN amount ELSE 0 END AS debit,
                        CASE WHEN `type` = 'credit' THEN amount ELSE 0 END AS credit
                    FROM journal_temp WHERE user_id = p_user_id;

                    CALL sp_record_general_journal(v_transaction_date, v_description, v_reference_id);
                    DELETE FROM journal_temp WHERE user_id = p_user_id;
                    COMMIT;
                ELSE
                    ROLLBACK;
                    SIGNAL SQLSTATE '45000'
                    SET MESSAGE_TEXT = 'Cannot post transaction. Debits must equal Credits. Please check your entries.';
                END IF;
            END",

            // sp_record_general_journal
            "CREATE PROCEDURE sp_record_general_journal(
                IN p_transaction_date DATE,
                IN p_description TEXT,
                IN p_reference_id VARCHAR(50)
            )
            BEGIN
                DECLARE v_total_debit DECIMAL(15,2) DEFAULT 0;
                DECLARE v_total_credit DECIMAL(15,2) DEFAULT 0;
                DECLARE v_is_balanced TINYINT(1) DEFAULT 0;

                SELECT SUM(debit), SUM(credit) INTO v_total_debit, v_total_credit
                FROM tmp_journal_entries;

                IF v_total_debit = v_total_credit AND v_total_debit > 0 THEN
                    SET v_is_balanced = 1;
                END IF;

                START TRANSACTION;

                IF v_is_balanced = 1 THEN
                    INSERT INTO `journal` (`transaction_date`, `account_id`, `debit`, `credit`, `description`, `reference_id`)
                    SELECT p_transaction_date, account_id, debit, credit, p_description, p_reference_id
                    FROM tmp_journal_entries;

                    DELETE FROM tmp_journal_entries;
                    COMMIT;
                ELSE
                    ROLLBACK;
                    DELETE FROM tmp_journal_entries;
                    SIGNAL SQLSTATE '45000'
                    SET MESSAGE_TEXT = 'Transaction is not balanced. Debits must equal Credits. Please check your entries.';
                END IF;
            END",

            // sp_reverse_transaction
            "CREATE PROCEDURE sp_reverse_transaction(
                IN p_reference_id VARCHAR(50),
                IN p_reversal_reference_id VARCHAR(50),
                IN p_reversal_date DATE,
                IN p_reversal_description TEXT
            )
            BEGIN
                DECLARE v_transaction_exists INT DEFAULT 0;
                DECLARE v_reversal_exists INT DEFAULT 0;
                DECLARE v_done INT DEFAULT FALSE;
                DECLARE v_account_id INT;
                DECLARE v_debit DECIMAL(15,2);
                DECLARE v_credit DECIMAL(15,2);
                DECLARE v_description TEXT;
                DECLARE v_original_id INT;
                
                DECLARE cur_original CURSOR FOR 
                    SELECT id, account_id, debit, credit, description 
                    FROM journal 
                    WHERE reference_id = p_reference_id;
                
                DECLARE CONTINUE HANDLER FOR NOT FOUND SET v_done = TRUE;

                SELECT COUNT(*) INTO v_transaction_exists 
                FROM journal WHERE reference_id = p_reference_id;

                SELECT COUNT(*) INTO v_reversal_exists 
                FROM journal WHERE reference_id = p_reversal_reference_id;

                IF v_transaction_exists = 0 THEN
                    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Original transaction not found.';
                END IF;

                IF v_reversal_exists > 0 THEN
                    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Reversal reference ID already exists.';
                END IF;

                START TRANSACTION;

                OPEN cur_original;
                
                read_loop: LOOP
                    FETCH cur_original INTO v_original_id, v_account_id, v_debit, v_credit, v_description;
                    IF v_done THEN
                        LEAVE read_loop;
                    END IF;
                    
                    INSERT INTO journal (
                        transaction_date, 
                        account_id, 
                        debit, 
                        credit, 
                        description, 
                        reference_id, 
                        is_reversal, 
                        reverses_transaction_id
                    ) VALUES (
                        p_reversal_date,
                        v_account_id,
                        v_credit,
                        v_debit,
                        CONCAT('REVERSAL: ', COALESCE(p_reversal_description, v_description)),
                        p_reversal_reference_id,
                        1,
                        v_original_id
                    );
                END LOOP;
                
                CLOSE cur_original;

                COMMIT;
            END"
        ];

        // Execute each procedure creation
        foreach ($procedures as $procedure) {
            $this->db->query($procedure);
        }

        // Restore original SQL mode
        $this->db->query("SET SQL_MODE = @OLD_SQL_MODE");
    }

    public function down()
    {
        // Drop all procedures in reverse order
        $procedures = [
            'sp_reverse_transaction',
            'sp_record_general_journal', 
            'sp_post_journal_cart',
            'sp_get_user_menu',
            'sp_clear_journal_cart',
            'sp_check_user_permission',
            'sp_add_to_journal_cart'
        ];

        foreach ($procedures as $procedure) {
            $this->db->query("DROP PROCEDURE IF EXISTS {$procedure}");
        }
    }
}