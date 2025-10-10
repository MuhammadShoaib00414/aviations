<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Exception;

class DropTables extends Command
{

    /**
     * The name and signature of the console command.
     *
     * Usage: php artisan db:drop-tables
     */

    protected $signature = 'db:drop-tables';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Drops Tables from the database';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $tables = [
            'hrm_account_lists',
            'hrm_admin_payment_settings',
            'hrm_allowance_options',
            'hrm_allowances',
            'hrm_announcement_employees',
            'hrm_announcements',
            'hrm_appraisals',
            'hrm_approvals',
            'hrm_assets',
            'hrm_attendance_employees',
            'hrm_award_types',
            'hrm_awards',
            'hrm_branches',
            'hrm_ch_favorites',
            'hrm_ch_messages',
            'hrm_commissions',
            'hrm_company_policies',
            'hrm_competencies',
            'hrm_complaints',
            'hrm_contract',
            'hrm_contract_attechments',
            'hrm_contract_comments',
            'hrm_contract_notes',
            'hrm_contract_types',
            'hrm_coupons',
            'hrm_custom_questions',
            'hrm_deduction_options',
            'hrm_departments',
            'hrm_deposits',
            'hrm_designations',
            'hrm_documents',
            'hrm_ducument_uploads',
            'hrm_email_template_langs',
            'hrm_email_templates',
            'hrm_employee_documents',
            'hrm_event_employees',
            'hrm_events',
            'hrm_expense_types',
            'hrm_expenses',
            'hrm_experience_certificates',
            'hrm_failed_jobs',
            'hrm_generate_offer_letters',
            'hrm_genrate_payslip_options',
            'hrm_goal_trackings',
            'hrm_goal_types',
            'hrm_holidays',
            'hrm_income_types',
            'hrm_indicators',
            'hrm_interview_schedules',
            'hrm_ip_restricts',
            'hrm_job_application_notes',
            'hrm_job_applications',
            'hrm_job_categories',
            'hrm_job_on_boards',
            'hrm_job_stages',
            'hrm_jobs',
            'hrm_join_us',
            'hrm_joining_letters',
            'hrm_landing_page_sections',
            'hrm_landing_page_settings',
            'hrm_languages',
            'hrm_loan_options',
            'hrm_loans',
            'hrm_login_details',
            'hrm_meeting_employees',
            'hrm_meetings',
            'hrm_migrations',
            'hrm_model_has_permissions',
            'hrm_model_has_roles',
            'hrm_noc_certificates',
            'hrm_notification_template_langs',
            'hrm_notification_templates',
            'hrm_orders',
            'hrm_other_payments',
            'hrm_overtimes',
            'hrm_password_resets',
            'hrm_pay_slips',
            'hrm_payees',
            'hrm_payers',
            'hrm_payment_types',
            'hrm_payslip_types',
            'hrm_performance__types',
            'hrm_permissions',
            'hrm_personal_access_tokens',
            'hrm_plan_requests',
            'hrm_plans',
            'hrm_promotions',
            'hrm_resignations',
            'hrm_role_has_permissions',
            'hrm_roles',
            'hrm_saturation_deductions',
            'hrm_set_salaries',
            'hrm_settings',
            'hrm_template',
            'hrm_termination_types',
            'hrm_terminations',
            'hrm_ticket_replies',
            'hrm_tickets',
            'hrm_time_sheets',
            'hrm_trainers',
            'hrm_training_types',
            'hrm_trainings',
            'hrm_transfer_balances',
            'hrm_transfers',
            'hrm_travels',
            'hrm_user_coupons',
            'hrm_user_email_templates',
            'hrm_users',
            'hrm_warnings',
            'hrm_webhooks',
            'hrm_zoom_meetings',
            'regions',
        ];

        $this->warn('⚠️ This will permanently DROP the following tables:');
        foreach ($tables as $table) {
            $this->line("- {$table}");
        }

        if ($this->confirm('Are you sure you want to continue? This action CANNOT be undone.', false)) {
            foreach ($tables as $table) {
                try {
                    DB::statement("DROP TABLE IF EXISTS `$table`");
                    $this->info("✅ Dropped table: {$table}");
                } catch (Exception $e) {
                    $this->error("❌ Failed to drop {$table}: " . $e->getMessage());
                }
            }

            $this->info('🔥 All selected tables processed successfully.');
        } else {
            $this->info('Operation cancelled.');
        }
    }

}
