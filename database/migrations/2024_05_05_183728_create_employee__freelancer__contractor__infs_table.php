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
        Schema::create('employee__freelancer__contractor__infs', function (Blueprint $table) {
            $table->id();
            $table->string('HR_Manager', 100)->nullable();
            $table->string('Corporate_Law', 100)->nullable();
            $table->string('Tax_Accountant', 100)->nullable();
            $table->string('Quickbooks', 100)->nullable();
            $table->string('MySQL', 100)->nullable();
            $table->string('Python_Django', 100)->nullable();
            $table->string('MERN', 100)->nullable();
            $table->string('MEAN', 100)->nullable();
            $table->string('GraphicDesigner', 100)->nullable();
            $table->string('VirtualAssitant', 100)->nullable();
            $table->string('CustomerSupport', 100)->nullable();
            $table->string('Sales', 100)->nullable();
            $table->string('Telemarketing', 100)->nullable();
            $table->string('Life_Insurance', 100)->nullable();
            $table->string('Non_Life_Insurance', 100)->nullable();
            $table->string('WordPress', 100)->nullable();
            $table->string('PHP_Laravel', 100)->nullable();
            $table->string('OnpageSEO', 100)->nullable();
            $table->string('OffPageSEO', 100)->nullable();
            $table->string('TechnicalSEO', 100)->nullable();
            $table->string('ContentWriter', 100)->nullable();
            $table->string('SocialMedia', 100)->nullable();
            $table->string('Model', 100)->nullable();
            $table->string('Actress', 100)->nullable();
            $table->string('Videographer', 100)->nullable();
            $table->string('VideoAnimation', 100)->nullable();
            $table->string('full_name', 100)->nullable();
            $table->string('cnic_number', 100)->nullable();
            $table->string('business_name', 100)->nullable();
            $table->string('ntn', 100)->nullable();
            $table->string('PhoneNumber', 100)->nullable();
            $table->string('Website', 100)->nullable();
            $table->string('LinkedinID', 100)->nullable();
            $table->string('Email', 100)->nullable();
            $table->string('FiverrID', 100)->nullable();
            $table->string('FacebookID', 100)->nullable();
            $table->string('project_type', 100)->nullable();
            $table->string('MinimumHourlyRate', 100)->nullable();
            $table->string('MinimumDailyRate', 100)->nullable();
            $table->string('MinimumMonthlySalary', 100)->nullable();
            $table->string('CompanyName', 100)->nullable();
            $table->string('Salary', 100)->nullable();
            $table->string('EndingDate', 100)->nullable();
            $table->string('ManagerPhoneNumber', 100)->nullable();
            $table->string('about_yourself', 100)->nullable();
            $table->string('JobTitle', 100)->nullable();
            $table->string('StartingDate', 100)->nullable();
            $table->string('Reasonforleaving', 100)->nullable();
            $table->string('other_job_experience', 100)->nullable();
            $table->string('other_job_experience1', 100)->nullable();
            $table->string('JobTitle1', 100)->nullable();
            $table->string('Salary1', 100)->nullable();
            $table->string('StartingDate1', 100)->nullable();
            $table->string('EndingDate1', 100)->nullable();
            $table->string('ReasonForLeaving1', 100)->nullable();
            $table->string('ManagerPhoneNumber1', 100)->nullable();
            $table->string('other_job_experience_01', 100)->nullable();
            $table->string('CompanyName2', 100)->nullable();
            $table->string('JobTitle2', 100)->nullable();
            $table->string('Salary2', 100)->nullable();
            $table->string('StartingDate2', 100)->nullable();
            $table->string('EndingDate2', 100)->nullable();
            $table->string('ReasonForLeaving2', 100)->nullable();
            $table->string('ManagerPhoneNumber2', 100)->nullable();
            $table->string('ReferredBy', 100)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee__freelancer__contractor__infs');
    }
};
