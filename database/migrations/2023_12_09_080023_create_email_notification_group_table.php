<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEmailNotificationGroupTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('email_notification_group', function (Blueprint $table) {
            $table->id();
            $table->string('group_name');
            $table->text('email_addresses');
            $table->boolean('diverted_flights')->default(false);
            $table->boolean('auto_created_flights')->default(false);
            $table->text('details')->nullable();
            $table->boolean('disabled')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('email_notification_group');
    }
}
