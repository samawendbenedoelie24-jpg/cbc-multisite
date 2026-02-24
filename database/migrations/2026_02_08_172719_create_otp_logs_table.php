// database/migrations/xxxx_create_otp_logs_table.php
public function up()
{
    Schema::create('otp_logs', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->string('otp_code');
        $table->boolean('success')->default(false);
        $table->ipAddress('ip_address')->nullable();
        $table->timestamps();
    });
}

public function down()
{
    Schema::dropIfExists('otp_logs');
}
