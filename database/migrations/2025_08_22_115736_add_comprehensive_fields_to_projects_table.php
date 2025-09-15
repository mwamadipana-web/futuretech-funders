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
        Schema::table('projects', function (Blueprint $table) {
            // Add new fields after existing ones
            $table->string('slug')->unique()->after('title');
            $table->text('short_description')->after('description');
            $table->text('problem_statement')->after('short_description');
            $table->text('solution_overview')->after('problem_statement');
            $table->text('target_market')->after('solution_overview');
            $table->text('business_model')->after('target_market');
            $table->text('revenue_model')->after('business_model');
            $table->text('competitive_advantage')->after('revenue_model');
            
            // Replace technologies field with comprehensive technology_stack
            $table->dropColumn('technologies');
            $table->json('technology_stack')->nullable()->after('competitive_advantage');
            $table->json('development_stage')->nullable()->after('technology_stack');
            $table->json('funding_stage')->nullable()->after('development_stage');
            
            // Financial Information
            $table->decimal('funding_amount_needed', 15, 2)->default(0)->after('funding_stage');
            $table->decimal('funding_amount_raised', 15, 2)->default(0)->after('funding_amount_needed');
            $table->decimal('equity_offered', 5, 2)->nullable()->after('funding_amount_raised');
            $table->decimal('expected_roi', 5, 2)->nullable()->after('equity_offered');
            $table->integer('timeline')->nullable()->after('expected_roi'); // in months
            $table->integer('team_size')->nullable()->after('timeline');
            $table->integer('founder_experience')->nullable()->after('team_size'); // in years
            
            // Business & Legal
            $table->text('intellectual_property')->nullable()->after('founder_experience');
            $table->text('regulatory_compliance')->nullable()->after('intellectual_property');
            $table->decimal('market_size', 15, 2)->nullable()->after('regulatory_compliance');
            $table->decimal('growth_potential', 5, 2)->nullable()->after('market_size');
            $table->json('risk_factors')->nullable()->after('growth_potential');
            $table->text('exit_strategy')->nullable()->after('risk_factors');
            $table->json('success_metrics')->nullable()->after('exit_strategy');
            $table->json('milestones')->nullable()->after('success_metrics');
            $table->json('partnerships')->nullable()->after('milestones');
            $table->json('customer_validation')->nullable()->after('partnerships');
            $table->json('traction_metrics')->nullable()->after('customer_validation');
            $table->json('financial_projections')->nullable()->after('traction_metrics');
            $table->text('legal_structure')->nullable()->after('financial_projections');
            $table->text('tax_considerations')->nullable()->after('legal_structure');
            
            // International & Professional Standards
            $table->text('international_expansion')->nullable()->after('tax_considerations');
            $table->text('sustainability_focus')->nullable()->after('international_expansion');
            $table->text('social_impact')->nullable()->after('sustainability_focus');
            $table->json('industry_standards')->nullable()->after('social_impact');
            $table->json('certifications')->nullable()->after('industry_standards');
            $table->text('quality_assurance')->nullable()->after('certifications');
            $table->json('security_compliance')->nullable()->after('quality_assurance');
            $table->json('data_privacy')->nullable()->after('security_compliance');
            $table->json('accessibility')->nullable()->after('data_privacy');
            $table->json('inclusivity')->nullable()->after('accessibility');
            $table->text('environmental_impact')->nullable()->after('inclusivity');
            $table->json('ethical_considerations')->nullable()->after('environmental_impact');
            $table->json('diversity_initiatives')->nullable()->after('ethical_considerations');
            
            // Community & Learning
            $table->json('mentorship_program')->nullable()->after('diversity_initiatives');
            $table->json('networking_opportunities')->nullable()->after('mentorship_program');
            $table->json('learning_resources')->nullable()->after('networking_opportunities');
            $table->json('community_engagement')->nullable()->after('learning_resources');
            
            // Project Management
            $table->enum('status', ['draft', 'pending', 'active', 'funded', 'completed', 'archived', 'rejected'])->default('draft')->after('community_engagement');
            $table->boolean('featured')->default(false)->after('status');
            $table->enum('priority_level', ['low', 'medium', 'high', 'critical'])->default('medium')->after('featured');
            $table->json('tags')->nullable()->after('priority_level');
            $table->string('category')->nullable()->after('tags');
            $table->string('subcategory')->nullable()->after('category');
            
            // Location & International
            $table->string('location')->nullable()->after('subcategory');
            $table->string('timezone')->nullable()->after('location');
            $table->text('language_requirements')->nullable()->after('timezone');
            $table->text('cultural_considerations')->nullable()->after('language_requirements');
            $table->string('legal_jurisdiction')->nullable()->after('cultural_considerations');
            $table->string('currency', 3)->default('USD')->after('legal_jurisdiction');
            
            // Contract & Legal Details
            $table->json('payment_methods')->nullable()->after('currency');
            $table->json('contract_terms')->nullable()->after('payment_methods');
            $table->json('dispute_resolution')->nullable()->after('contract_terms');
            $table->text('confidentiality_agreement')->nullable()->after('dispute_resolution');
            $table->text('non_compete_clause')->nullable()->after('confidentiality_agreement');
            $table->json('intellectual_property_rights')->nullable()->after('non_compete_clause');
            $table->json('data_ownership')->nullable()->after('intellectual_property_rights');
            
            // Additional Relationships
            $table->foreignId('user_id')->constrained()->onDelete('cascade')->after('data_ownership');
            $table->foreignId('mentor_id')->nullable()->constrained()->onDelete('set null')->after('user_id');
            $table->foreignId('investor_id')->nullable()->constrained()->onDelete('set null')->after('mentor_id');
            
            // Approval & Publishing
            $table->boolean('approved')->default(false)->after('investor_id');
            $table->timestamp('approved_at')->nullable()->after('approved');
            $table->foreignId('approved_by')->nullable()->constrained('users')->onDelete('set null')->after('approved_at');
            $table->text('rejection_reason')->nullable()->after('approved_by');
            $table->timestamp('published_at')->nullable()->after('rejection_reason');
            $table->timestamp('archived_at')->nullable()->after('published_at');
            
            // Drop old fields
            $table->dropColumn(['live_url', 'source_code_url']);
        });
        
        // Create pivot tables for many-to-many relationships
        Schema::create('project_student', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->onDelete('cascade');
            $table->foreignId('student_id')->constrained()->onDelete('cascade');
            $table->enum('role', ['contributor', 'developer', 'designer', 'researcher', 'tester', 'documentation'])->default('contributor');
            $table->text('contribution_description')->nullable();
            $table->timestamp('joined_at')->useCurrent();
            $table->timestamp('left_at')->nullable();
            $table->timestamps();
            
            $table->unique(['project_id', 'student_id']);
        });
        
        Schema::create('project_mentor', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->onDelete('cascade');
            $table->foreignId('mentor_id')->constrained()->onDelete('cascade');
            $table->enum('role', ['technical_mentor', 'business_mentor', 'industry_mentor', 'financial_mentor', 'legal_mentor'])->default('technical_mentor');
            $table->text('mentorship_focus')->nullable();
            $table->timestamp('started_at')->useCurrent();
            $table->timestamp('ended_at')->nullable();
            $table->timestamps();
            
            $table->unique(['project_id', 'mentor_id']);
        });
        
        Schema::create('project_investor', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->onDelete('cascade');
            $table->foreignId('investor_id')->constrained()->onDelete('cascade');
            $table->enum('investment_type', ['equity', 'debt', 'convertible_note', 'grant', 'donation'])->default('equity');
            $table->decimal('investment_amount', 15, 2);
            $table->decimal('equity_percentage', 5, 2)->nullable();
            $table->text('investment_terms')->nullable();
            $table->timestamp('invested_at')->useCurrent();
            $table->timestamp('exit_at')->nullable();
            $table->timestamps();
            
            $table->unique(['project_id', 'investor_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('project_investor');
        Schema::dropIfExists('project_mentor');
        Schema::dropIfExists('project_student');
        
        Schema::table('projects', function (Blueprint $table) {
            // Remove all added fields
            $table->dropColumn([
                'slug', 'short_description', 'problem_statement', 'solution_overview', 'target_market',
                'business_model', 'revenue_model', 'competitive_advantage', 'technology_stack', 'development_stage',
                'funding_stage', 'funding_amount_needed', 'funding_amount_raised', 'equity_offered', 'expected_roi',
                'timeline', 'team_size', 'founder_experience', 'intellectual_property', 'regulatory_compliance',
                'market_size', 'growth_potential', 'risk_factors', 'exit_strategy', 'success_metrics', 'milestones',
                'partnerships', 'customer_validation', 'traction_metrics', 'financial_projections', 'legal_structure',
                'tax_considerations', 'international_expansion', 'sustainability_focus', 'social_impact',
                'industry_standards', 'certifications', 'quality_assurance', 'security_compliance', 'data_privacy',
                'accessibility', 'inclusivity', 'environmental_impact', 'ethical_considerations', 'diversity_initiatives',
                'mentorship_program', 'networking_opportunities', 'learning_resources', 'community_engagement',
                'status', 'featured', 'priority_level', 'tags', 'category', 'subcategory', 'location', 'timezone',
                'language_requirements', 'cultural_considerations', 'legal_jurisdiction', 'currency', 'payment_methods',
                'contract_terms', 'dispute_resolution', 'confidentiality_agreement', 'non_compete_clause',
                'intellectual_property_rights', 'data_ownership', 'mentor_id', 'investor_id', 'approved',
                'approved_at', 'approved_by', 'rejection_reason', 'published_at', 'archived_at'
            ]);
            
            // Restore original fields
            $table->string('technologies')->after('description');
            $table->string('live_url')->nullable()->after('technologies');
            $table->string('source_code_url')->nullable()->after('live_url');
            $table->dropForeign(['user_id']);
            $table->dropColumn('user_id');
        });
    }
};
