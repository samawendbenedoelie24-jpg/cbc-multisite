public function up() {
    Schema::table('users', function (Blueprint $table) {
        $table->string('site')->default('siege'); // siege ou annexe
    });
}
