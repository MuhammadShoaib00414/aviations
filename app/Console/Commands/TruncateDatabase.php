<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class TruncateDatabase extends Command
{
    /**
     * Command signature.
     * Usage: php artisan db:truncate
     */
    protected $signature = 'db:truncate';

    /**
     * Command description.
     */
    protected $description = 'Truncate only the specified tables.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $tables = [
            'aircraft',
            'aircraft_types',
            'airline',
            'aircraft_type_master',
            'aircraft_classes',
            'aircraft_registration_prefix',
            'airline_airport_terminals',
            'airline_cabins',
            'airline_contacts',
            'airline_fhr_fields',
            'airline_license',
            'airline_otp_settings',
            'airline_pts_field',
            'airline_sla',
            'airline_sla_services',
            'airline_ssr_settings',
            'airline_staff_option',
            'airlines_settings',
            'airport_employee',
            'airport_terminals',
            'airport_type',
            'announcement_attachments',
            'announcements',
            'arr',
            'asset_assignments',
            'asset_types',
            'assets',
            'attendances',
            'auto_schedule_logs',
            'caterings',
            'chat_ssr',
            'chats',
            'client_airport_airline_mapping',
            'client_configurations',
            'companies',
            'conditions',
            'crawler_history',
            'delay_code',
            'delay_code_groups',
            'departments',
            'documents',
            'dsr',
            'email_notification_fhrs',
            'email_notification_group',
            'employee_authorized_airlines',
            'employee_service_transections',
            'fa_daily_counts',
            'favorite_flights',
            'flight_comm_ckin',
            'flight_data_api_responses',
            'flight_day_pairings',
            'flight_delays',
            'flight_numbers',
            'flight_positions',
            'flight_sector_ldm',
            'flight_sequences',
            'flights',
            'history_attach_license',
            'zone_seatings',
            'temp_files',
            't_r_c_s',
            'sub_fleets',
            'staff_sequences',
            'staff_planning_events',
            'staff_breaks',
            'staff_attendance',
            'staff_airport',
            'staff_airline_slas',
            'rosters',
            'roster_setting',
            'roster_services',
            'roster_service_events',
            'roster_service_employee',
            'review_requireds',
            'read_and_sign',
            'pts',
            'password_otps',
            'occ',
            'messages_log',
            'messages',
            'loadsheets',
            'license_approvals',
            'license_approval_email_notifis',
            'library_location',
            'library',
            'libraries_folders',
            'leave_logs',
            'leave_hierarchies',
            'leave_approvals',
            'jobs',
            'imap_msgs',
            'hrm_zoom_meetings',
        ];

        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        foreach ($tables as $table) {
            DB::table($table)->truncate();
            $this->info("Truncated: {$table}");
        }

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $this->info('✅ Selected tables truncated successfully.');
    }
}
