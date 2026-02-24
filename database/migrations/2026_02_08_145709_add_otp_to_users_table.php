// database/migrations/xxxx_add_otp_to_users_table.php
public function up()
{
    Schema::table('users', function (Blueprint $table) {
        $table->string('otp_code')->nullable();
        $table->timestamp('otp_expires_at')->nullable();
        $table->integer('otp_attempts')->default(0);
        $table->unsignedBigInteger('site_id')->nullable(); // pour multi-site
        $table->string('role')->default('agent'); // agent, responsable, admin
    });
}

public function down()
{
    Schema::table('users', function (Blueprint $table) {
        $table->dropColumn(['otp_code', 'otp_expires_at', 'otp_attempts', 'site_id', 'role']);
    });
}
