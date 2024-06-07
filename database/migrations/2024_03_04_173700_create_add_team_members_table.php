<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('add_team_members', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');

            $table->dateTime('start_date');
            $table->string('First_Name');
            $table->string('Middle_Name')->nullable();
            $table->string('Surname');
            $table->string('Company_Name')->nullable();
            $table->string('CNIC_NTN')->nullable();
            $table->string('Cell')->nullable();
            $table->string('Email')->nullable();
            $table->string('Address_Line_1')->nullable();
            $table->string('Address_Line_2')->nullable();
            $table->string('City')->nullable();
            $table->string('Province')->nullable();
            $table->boolean('status')->default(0);
            $table->string('salary_type');
            $table->boolean('Tax_Accountant')->nullable();
            $table->boolean('Life_Insurance')->nullable();
            $table->boolean('Non_Life_Insurance')->nullable();
            $table->boolean('Wordpress')->nullable();
            $table->boolean('PHP_Laravel')->nullable();
            $table->boolean('MySQL')->nullable();
            $table->boolean('On_Page_SEO')->nullable();
            $table->boolean('Off_Page_SEO')->nullable();
            $table->boolean('Technical_SEO')->nullable();
            $table->boolean('PPC')->nullable();
            $table->boolean('Non_LifeInsurance')->nullable();
            $table->boolean('Content_Writer')->nullable();
            $table->text('Notes')->nullable();
            $table->boolean('Social_Media')->nullable();
            $table->boolean('Graphic_Designer')->nullable();
            $table->string('image')->nullable();

            $table->string('EmployeeID')->nullable();
            $table->string('EmployeeJobDept')->nullable();
            $table->string('EmployeeBankName')->nullable();
            $table->string('EmployeeAccount')->nullable();
            $table->string('EmployeeIBAN')->nullable();

            $table->string('Bonus')->nullable();
            $table->string('Commission')->nullable();
            $table->string('Allowance')->nullable();
            $table->string('Gift')->nullable();

            $table->string('Insurance')->nullable();
            $table->string('EmployerPF')->nullable();
            $table->string('Gratuity')->nullable();

            $table->string('BaseSalary')->nullable();
            $table->string('TotalOvetime')->nullable();

            $table->string('flatRateWithCommision')->nullable();
            $table->string('addPension')->nullable();
            $table->string('Extra1')->nullable();
            $table->string('Extra2')->nullable();
            $table->string('Extra3')->nullable();

            $table->timestamps();
        });
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('add_team_members');
    }
};
