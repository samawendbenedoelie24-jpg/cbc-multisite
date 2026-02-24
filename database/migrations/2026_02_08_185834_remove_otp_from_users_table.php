public function up()
{
    Schema::table('users', function (Blueprint $table) {
        $table->dropColumn([
            'otp_code',
            'otp_expires_at',
            'otp_attempts'
        ]);
    });
}

public function down()
{
    Schema::table('users', function (Blueprint $table) {
        $table->string('otp_code')->nullable();
        $table->timestamp('otp_expires_at')->nullable();
        $table->integer('otp_attempts')->default(0);
    });
}
