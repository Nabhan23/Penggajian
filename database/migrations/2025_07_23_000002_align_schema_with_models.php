<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Menyelaraskan skema database lama (dibuat manual) dengan model aplikasi.
 * Migration ini hanya menambah tabel/kolom yang belum ada dan mengganti nama
 * kolom lama. Tidak ada tabel atau baris data yang dihapus.
 */
return new class extends Migration
{
    public function up(): void
    {
        $this->createMissingFrameworkTables();
        $this->alignRoles();
        $this->alignPositions();
        $this->alignEmployees();
        $this->alignAttendances();
        $this->alignLeaves();
        $this->alignAllowancesAndDeductions();
        $this->alignPayrolls();
        $this->alignPayrollDetails();
        $this->alignSalarySlips();
        $this->alignLegacyEnums();
    }

    public function down(): void
    {
        // Tidak ada rollback: data harus tetap aman.
    }

    private function createMissingFrameworkTables(): void
    {
        if (! Schema::hasTable('password_reset_tokens')) {
            Schema::create('password_reset_tokens', function (Blueprint $table) {
                $table->string('email')->primary();
                $table->string('token');
                $table->timestamp('created_at')->nullable();
            });
        }

        if (! Schema::hasTable('sessions')) {
            Schema::create('sessions', function (Blueprint $table) {
                $table->string('id')->primary();
                $table->foreignId('user_id')->nullable()->index();
                $table->string('ip_address', 45)->nullable();
                $table->text('user_agent')->nullable();
                $table->longText('payload');
                $table->integer('last_activity')->index();
            });
        }

        if (! Schema::hasTable('cache')) {
            Schema::create('cache', function (Blueprint $table) {
                $table->string('key')->primary();
                $table->mediumText('value');
                $table->integer('expiration')->index();
            });
        }

        if (! Schema::hasTable('cache_locks')) {
            Schema::create('cache_locks', function (Blueprint $table) {
                $table->string('key')->primary();
                $table->string('owner');
                $table->integer('expiration')->index();
            });
        }

        if (! Schema::hasTable('jobs')) {
            Schema::create('jobs', function (Blueprint $table) {
                $table->id();
                $table->string('queue')->index();
                $table->longText('payload');
                $table->unsignedTinyInteger('attempts');
                $table->unsignedInteger('reserved_at')->nullable();
                $table->unsignedInteger('available_at');
                $table->unsignedInteger('created_at');
            });
        }

        if (! Schema::hasTable('job_batches')) {
            Schema::create('job_batches', function (Blueprint $table) {
                $table->string('id')->primary();
                $table->string('name');
                $table->integer('total_jobs');
                $table->integer('pending_jobs');
                $table->integer('failed_jobs');
                $table->longText('failed_job_ids');
                $table->mediumText('options')->nullable();
                $table->integer('cancelled_at')->nullable();
                $table->integer('created_at');
                $table->integer('finished_at')->nullable();
            });
        }

        if (! Schema::hasTable('failed_jobs')) {
            Schema::create('failed_jobs', function (Blueprint $table) {
                $table->id();
                $table->string('uuid')->unique();
                $table->text('connection');
                $table->text('queue');
                $table->longText('payload');
                $table->longText('exception');
                $table->timestamp('failed_at')->useCurrent();
            });
        }

        if (! Schema::hasTable('notifications')) {
            Schema::create('notifications', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->string('type');
                $table->text('data')->nullable();
                $table->string('link')->nullable();
                $table->timestamp('read_at')->nullable();
                $table->timestamps();

                $table->index(['user_id', 'read_at']);
            });
        }
    }

    private function alignRoles(): void
    {
        if (! Schema::hasColumn('roles', 'slug')) {
            Schema::table('roles', function (Blueprint $table) {
                $table->string('slug')->nullable()->after('name');
            });

            // Samakan dengan slug yang dipakai RoleSeeder.
            DB::table('roles')->update([
                'slug' => DB::raw("CASE LOWER(name)
                    WHEN 'karyawan' THEN 'employee'
                    ELSE LOWER(name)
                END"),
            ]);

            Schema::table('roles', function (Blueprint $table) {
                $table->unique('slug');
            });
        }
    }

    private function alignPositions(): void
    {
        if (Schema::hasColumn('positions', 'basic_salary') && ! Schema::hasColumn('positions', 'base_salary')) {
            Schema::table('positions', function (Blueprint $table) {
                $table->renameColumn('basic_salary', 'base_salary');
            });
        }

        if (Schema::hasColumn('positions', 'allowance_position') && ! Schema::hasColumn('positions', 'allowance')) {
            Schema::table('positions', function (Blueprint $table) {
                $table->renameColumn('allowance_position', 'allowance');
            });
        }

        Schema::table('positions', function (Blueprint $table) {
            if (! Schema::hasColumn('positions', 'department_id')) {
                $table->foreignId('department_id')->nullable()->after('id')
                    ->constrained()->nullOnDelete();
            }

            if (! Schema::hasColumn('positions', 'description')) {
                $table->text('description')->nullable();
            }
        });
    }

    private function alignEmployees(): void
    {
        if (Schema::hasColumn('employees', 'join_date') && ! Schema::hasColumn('employees', 'hire_date')) {
            Schema::table('employees', function (Blueprint $table) {
                $table->renameColumn('join_date', 'hire_date');
            });
        }

        if (Schema::hasColumn('employees', 'employment_status') && ! Schema::hasColumn('employees', 'status')) {
            Schema::table('employees', function (Blueprint $table) {
                $table->renameColumn('employment_status', 'status');
            });
        }

        Schema::table('employees', function (Blueprint $table) {
            foreach (['full_name', 'email', 'base_salary'] as $column) {
                if (Schema::hasColumn('employees', $column)) {
                    continue;
                }

                match ($column) {
                    'full_name' => $table->string('full_name')->nullable()->after('nik'),
                    'email' => $table->string('email')->nullable()->after('phone'),
                    'base_salary' => $table->decimal('base_salary', 15, 2)->default(0),
                };
            }
        });
    }

    private function alignAttendances(): void
    {
        if (Schema::hasColumn('attendances', 'attendance_date') && ! Schema::hasColumn('attendances', 'date')) {
            Schema::table('attendances', function (Blueprint $table) {
                $table->renameColumn('attendance_date', 'date');
            });
        }

        if (Schema::hasColumn('attendances', 'note') && ! Schema::hasColumn('attendances', 'notes')) {
            Schema::table('attendances', function (Blueprint $table) {
                $table->renameColumn('note', 'notes');
            });
        }
    }

    private function alignLeaves(): void
    {
        Schema::table('leaves', function (Blueprint $table) {
            if (! Schema::hasColumn('leaves', 'type')) {
                $table->string('type')->nullable()->after('reason');
            }

            if (! Schema::hasColumn('leaves', 'rejection_reason')) {
                $table->text('rejection_reason')->nullable();
            }

            if (! Schema::hasColumn('leaves', 'approved_by')) {
                $table->foreignId('approved_by')->nullable()
                    ->constrained('users')->nullOnDelete();
            }
        });
    }

    private function alignAllowancesAndDeductions(): void
    {
        foreach (['allowances', 'deductions'] as $name) {
            if (! Schema::hasColumn($name, 'is_active')) {
                Schema::table($name, function (Blueprint $table) {
                    $table->boolean('is_active')->default(true);
                });
            }
        }
    }

    private function alignPayrolls(): void
    {
        if (Schema::hasColumn('payrolls', 'basic_salary') && ! Schema::hasColumn('payrolls', 'base_salary')) {
            Schema::table('payrolls', function (Blueprint $table) {
                $table->renameColumn('basic_salary', 'base_salary');
            });
        }

        Schema::table('payrolls', function (Blueprint $table) {
            $decimal = ['allowance_total', 'bonus_total', 'deduction_total', 'tax', 'bpjs'];

            foreach ($decimal as $column) {
                if (! Schema::hasColumn('payrolls', $column)) {
                    $table->decimal($column, 15, 2)->default(0);
                }
            }

            if (! Schema::hasColumn('payrolls', 'department_id')) {
                $table->foreignId('department_id')->nullable()->constrained()->nullOnDelete();
            }

            if (! Schema::hasColumn('payrolls', 'position_id')) {
                $table->foreignId('position_id')->nullable()->constrained()->nullOnDelete();
            }

            if (! Schema::hasColumn('payrolls', 'status')) {
                $table->string('status')->default('draft');
            }

            if (! Schema::hasColumn('payrolls', 'payment_date')) {
                $table->date('payment_date')->nullable();
            }

            if (! Schema::hasColumn('payrolls', 'notes')) {
                $table->text('notes')->nullable();
            }

            if (! Schema::hasColumn('payrolls', 'is_notified')) {
                $table->boolean('is_notified')->default(false);
            }

            if (! Schema::hasColumn('payrolls', 'notified_at')) {
                $table->timestamp('notified_at')->nullable();
            }

            if (! Schema::hasColumn('payrolls', 'created_by')) {
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            }

            if (! Schema::hasColumn('payrolls', 'updated_by')) {
                $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            }
        });
    }

    private function alignPayrollDetails(): void
    {
        if (Schema::hasColumn('payroll_details', 'item_name') && ! Schema::hasColumn('payroll_details', 'name')) {
            Schema::table('payroll_details', function (Blueprint $table) {
                $table->renameColumn('item_name', 'name');
            });
        }

        if (Schema::hasColumn('payroll_details', 'item_type') && ! Schema::hasColumn('payroll_details', 'type')) {
            Schema::table('payroll_details', function (Blueprint $table) {
                $table->renameColumn('item_type', 'type');
            });
        }

        Schema::table('payroll_details', function (Blueprint $table) {
            if (! Schema::hasColumn('payroll_details', 'reference_type')) {
                $table->string('reference_type')->nullable();
            }

            if (! Schema::hasColumn('payroll_details', 'reference_id')) {
                $table->unsignedBigInteger('reference_id')->nullable();
            }
        });
    }

    /**
     * Skema lama memakai enum berbahasa Indonesia. Model memakai nilai Inggris.
     */
    private function alignLegacyEnums(): void
    {
        $changes = [
            ['attendances', 'status', "ENUM('present','permit','sick','absent') NOT NULL DEFAULT 'present'", 'present'],
            ['employees', 'gender', "ENUM('male','female') NULL", 'male'],
            ['employees', 'status', "ENUM('active','inactive','resigned') NOT NULL DEFAULT 'active'", 'active'],
            ['leaves', 'status', "ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending'", 'pending'],
        ];

        foreach ($changes as [$table, $column, $definition, $marker]) {
            $current = DB::selectOne("SHOW COLUMNS FROM `{$table}` LIKE '{$column}'");

            if ($current && ! str_contains($current->Type, $marker)) {
                DB::statement("ALTER TABLE `{$table}` MODIFY `{$column}` {$definition}");
            }
        }

        $type = DB::selectOne("SHOW COLUMNS FROM `payroll_details` LIKE 'type'");

        if ($type && str_starts_with($type->Type, 'enum')) {
            DB::statement("ALTER TABLE `payroll_details` MODIFY `type` VARCHAR(255) NOT NULL");
        }
    }

    private function alignSalarySlips(): void
    {
        Schema::table('salary_slips', function (Blueprint $table) {
            if (! Schema::hasColumn('salary_slips', 'file_path')) {
                $table->string('file_path')->nullable();
            }

            if (! Schema::hasColumn('salary_slips', 'is_sent')) {
                $table->boolean('is_sent')->default(false);
            }

            if (! Schema::hasColumn('salary_slips', 'sent_at')) {
                $table->timestamp('sent_at')->nullable();
            }
        });
    }
};
