<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasTable('students')) {
            return;
        }

        if (Schema::hasColumn('students', 'email') && ! Schema::hasColumn('students', 'email_address')) {
            DB::statement('ALTER TABLE students RENAME COLUMN email TO email_address');
        }

        if (! Schema::hasColumn('students', 'student_id')) {
            DB::statement('ALTER TABLE students ADD student_id VARCHAR(255) NOT NULL');
        }

        if (! Schema::hasColumn('students', 'full_name')) {
            DB::statement('ALTER TABLE students ADD full_name VARCHAR(255) NOT NULL');
        }

        if (! Schema::hasColumn('students', 'course')) {
            DB::statement('ALTER TABLE students ADD course VARCHAR(255) NOT NULL');
        }

        if (! Schema::hasColumn('students', 'year_level')) {
            DB::statement('ALTER TABLE students ADD year_level VARCHAR(50) NOT NULL');
        }

        if (! Schema::hasColumn('students', 'email_address')) {
            DB::statement('ALTER TABLE students ADD email_address VARCHAR(255) NOT NULL');
        }

        DB::statement('ALTER TABLE students MODIFY student_id VARCHAR(255) NOT NULL');
        DB::statement('ALTER TABLE students MODIFY full_name VARCHAR(255) NOT NULL');
        DB::statement('ALTER TABLE students MODIFY course VARCHAR(255) NOT NULL');
        DB::statement('ALTER TABLE students MODIFY year_level VARCHAR(50) NOT NULL');
        DB::statement('ALTER TABLE students MODIFY email_address VARCHAR(255) NOT NULL');

        if (! $this->hasIndex('students', 'students_student_id_unique')) {
            DB::statement('ALTER TABLE students ADD UNIQUE students_student_id_unique (student_id)');
        }

        if (! $this->hasIndex('students', 'students_email_address_unique')) {
            DB::statement('ALTER TABLE students ADD UNIQUE students_email_address_unique (email_address)');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (! Schema::hasTable('students')) {
            return;
        }

        if ($this->hasIndex('students', 'students_email_address_unique')) {
            DB::statement('ALTER TABLE students DROP INDEX students_email_address_unique');
        }

        if ($this->hasIndex('students', 'students_student_id_unique')) {
            DB::statement('ALTER TABLE students DROP INDEX students_student_id_unique');
        }

        if (Schema::hasColumn('students', 'email_address') && ! Schema::hasColumn('students', 'email')) {
            DB::statement('ALTER TABLE students RENAME COLUMN email_address TO email');
        }

        if (Schema::hasColumn('students', 'year_level')) {
            DB::statement('ALTER TABLE students MODIFY year_level INT NOT NULL');
        }
    }

    private function hasIndex(string $table, string $indexName): bool
    {
        $indexes = DB::select("SHOW INDEX FROM {$table} WHERE Key_name = ?", [$indexName]);

        return $indexes !== [];
    }
};
