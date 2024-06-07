<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('custom_payments', function (Blueprint $table) {
            $table->id();
            // customer schema 

            // old table fields 
            
          
            $table->integer('balance')->nullable(); // in number
            $table->integer('amount_paid')->nullable(); // in number
            $table->date('next_pay')->nullable(); // date of next pay 
            $table->date('pay_date')->nullable(); // date of pay date







            // new customer 
            $table->string('f_name')->nullable();     // reuse

            $table->string('m_name')->nullable();  
            $table->string('l_name')->nullable();   

            $table->string('email')->nullable();    // reuse
            $table->string('phone')->nullable();    // reuse

            $table->string('bus_phone')->nullable();
            $table->string('gender')->nullable();

            $table->date('dob')->nullable();    // reuse

            $table->string('ss#')->nullable();    // 9 digitals 
            $table->string('id#')->nullable();    // 8 digitals 
            $table->string('id_type')->nullable();

            $table->text('address')->nullable();    // reuse

            $table->string('city')->nullable();   
            $table->string('country')->nullable();   
            $table->string('state')->nullable();   
            $table->string('zip_code')->nullable();    // 5 digitals 
            $table->string('bus_own')->nullable();    // drop - own , rent 

            $table->string('bus_type')->nullable();   
            // $table->string('bus_name')->nullable();   
            $table->string('ein')->nullable();    // 8 digitals 
            $table->string('bus_name')->nullable();   
            $table->string('bus_website')->nullable();   
            $table->string('bus_address')->nullable();   
            $table->string('bus_city')->nullable();   
            $table->string('bus_country')->nullable();   
            $table->string('bus_zip')->nullable();  
            
            //* info card 
            $table->string('customer_type')->nullable();    
            $table->string('referral')->nullable();   
            $table->string('marital_status')->nullable();  



            //* spouse 
            $table->string('f_name_sp')->nullable();     // reuse

            $table->string('m_name_sp')->nullable();  
            $table->string('l_name_sp')->nullable();   

            $table->string('email_sp')->nullable();    // reuse
            $table->string('phone_sp')->nullable();    // reuse

            $table->string('bus_phone_sp')->nullable();
            $table->string('gender_sp')->nullable();

            $table->date('dob_sp')->nullable();    // reuse

            $table->string('ss#_sp')->nullable();    // 9 digitals 
            $table->string('id#_sp')->nullable();    // 8 digitals 
            $table->string('id_type_sp')->nullable();

            $table->text('address_sp')->nullable();    // reuse

            $table->string('city_sp')->nullable();   
            $table->string('country_sp')->nullable();   
            $table->string('state_sp')->nullable();   
            $table->string('zip_sp')->nullable();    // 5 digitals 
            $table->string('bus_own_sp')->nullable();    // drop - own , rent 

            $table->string('bus_type_sp')->nullable();   
            // $table->string('bus_name_sp')->nullable();   
            $table->string('ein_sp')->nullable();    // 8 digitals 
            $table->string('bus_name_sp')->nullable();   
            $table->string('bus_website_sp')->nullable();   
            $table->string('bus_address_sp')->nullable();   
            $table->string('bus_city_sp')->nullable();   
            $table->string('bus_country_sp')->nullable();   
            $table->string('bus_zip_sp')->nullable();  
 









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
        Schema::dropIfExists('custom_payments');
    }
};
