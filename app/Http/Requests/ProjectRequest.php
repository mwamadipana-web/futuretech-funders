<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProjectRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        // only allow updates if the user is logged in
        return backpack_auth()->check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $rules = [
            // Basic Project Information
            'title' => 'required|string|max:255',
            'short_description' => 'required|string|max:500',
            'description' => 'required|string',
            'problem_statement' => 'nullable|string',
            'solution_overview' => 'nullable|string',
            'target_market' => 'nullable|string',
            'business_model' => 'nullable|string',
            'revenue_model' => 'nullable|string',
            'competitive_advantage' => 'nullable|string',
            
            // Technology & Development
            'technology_stack' => 'nullable|array',
            'development_stage' => 'nullable|array',
            'funding_stage' => 'nullable|array',
            
            // Financial Information
            'funding_amount_needed' => 'nullable|numeric|min:0',
            'funding_amount_raised' => 'nullable|numeric|min:0',
            'equity_offered' => 'nullable|numeric|min:0|max:100',
            'expected_roi' => 'nullable|numeric|min:0|max:1000',
            'timeline' => 'nullable|integer|min:1|max:120',
            'team_size' => 'nullable|integer|min:1|max:1000',
            'founder_experience' => 'nullable|integer|min:0|max:50',
            
            // Business & Legal
            'intellectual_property' => 'nullable|string',
            'regulatory_compliance' => 'nullable|string',
            'market_size' => 'nullable|numeric|min:0',
            'growth_potential' => 'nullable|numeric|min:0|max:1000',
            'exit_strategy' => 'nullable|string',
            'legal_structure' => 'nullable|string',
            'tax_considerations' => 'nullable|string',
            
            // Arrays and Complex Fields
            'risk_factors' => 'nullable|array',
            'success_metrics' => 'nullable|array',
            'milestones' => 'nullable|array',
            
            // International & Professional Standards
            'international_expansion' => 'nullable|string',
            'sustainability_focus' => 'nullable|string',
            'social_impact' => 'nullable|string',
            'quality_assurance' => 'nullable|string',
            'environmental_impact' => 'nullable|string',
            'industry_standards' => 'nullable|array',
            'certifications' => 'nullable|array',
            'security_compliance' => 'nullable|array',
            'data_privacy' => 'nullable|array',
            
            // Project Management
            'status' => 'nullable|in:draft,pending,active,funded,completed,archived,rejected',
            'featured' => 'boolean',
            'priority_level' => 'nullable|in:low,medium,high,critical',
            'category' => 'nullable|string|max:255',
            'subcategory' => 'nullable|string|max:255',
            'tags' => 'nullable|array',
            
            // Location & International
            'location' => 'nullable|string|max:255',
            'timezone' => 'nullable|string|max:10',
            'language_requirements' => 'nullable|string',
            'cultural_considerations' => 'nullable|string',
            'legal_jurisdiction' => 'nullable|string|max:255',
            'currency' => 'nullable|string|size:3',
            
            // Relationships
            'user_id' => 'nullable|exists:users,id',
            'mentor_id' => 'nullable|exists:mentors,id',
            'investor_id' => 'nullable|exists:investors,id',
            'student_id' => 'nullable|exists:students,id',
            
            // Approval & Publishing
            'approved' => 'boolean',
            'approved_by' => 'nullable|exists:users,id',
            'rejection_reason' => 'nullable|string',
            'published_at' => 'nullable|date',
            'archived_at' => 'nullable|date',
        ];

        // For file uploads, use different rules based on whether it's a new file or existing path
        if ($this->isMethod('PUT') || $this->isMethod('PATCH')) {
            // Update operation - allow existing file paths or new files
            $rules['project_images'] = 'nullable';
            $rules['presentation_file'] = 'nullable';
            $rules['business_plan'] = 'nullable';
            $rules['financial_model'] = 'nullable';
        } else {
            // Create operation - validate new file uploads
            $rules['project_images'] = 'nullable|file|mimes:jpeg,jpg,png,gif,webp|max:2048';
            $rules['presentation_file'] = 'nullable|file|mimes:pdf,ppt,pptx,doc,docx|max:10240';
            $rules['business_plan'] = 'nullable|file|mimes:pdf,doc,docx|max:10240';
            $rules['financial_model'] = 'nullable|file|mimes:xlsx,xls,csv,pdf|max:10240';
        }

        return $rules;
    }

    /**
     * Get the validation attributes that apply to the request.
     *
     * @return array
     */
    public function attributes()
    {
        return [
            'title' => 'Project Title',
            'short_description' => 'Short Description',
            'description' => 'Full Description',
            'problem_statement' => 'Problem Statement',
            'solution_overview' => 'Solution Overview',
            'target_market' => 'Target Market',
            'business_model' => 'Business Model',
            'revenue_model' => 'Revenue Model',
            'competitive_advantage' => 'Competitive Advantage',
            'technology_stack' => 'Technology Stack',
            'development_stage' => 'Development Stage',
            'funding_stage' => 'Funding Stage',
            'funding_amount_needed' => 'Funding Amount Needed',
            'funding_amount_raised' => 'Funding Amount Raised',
            'equity_offered' => 'Equity Offered',
            'expected_roi' => 'Expected ROI',
            'timeline' => 'Timeline',
            'team_size' => 'Team Size',
            'founder_experience' => 'Founder Experience',
            'intellectual_property' => 'Intellectual Property',
            'regulatory_compliance' => 'Regulatory Compliance',
            'market_size' => 'Market Size',
            'growth_potential' => 'Growth Potential',
            'exit_strategy' => 'Exit Strategy',
            'legal_structure' => 'Legal Structure',
            'tax_considerations' => 'Tax Considerations',
            'risk_factors' => 'Risk Factors',
            'success_metrics' => 'Success Metrics',
            'milestones' => 'Milestones',
            'international_expansion' => 'International Expansion',
            'sustainability_focus' => 'Sustainability Focus',
            'social_impact' => 'Social Impact',
            'quality_assurance' => 'Quality Assurance',
            'environmental_impact' => 'Environmental Impact',
            'industry_standards' => 'Industry Standards',
            'certifications' => 'Certifications',
            'security_compliance' => 'Security Compliance',
            'data_privacy' => 'Data Privacy',
            'status' => 'Status',
            'featured' => 'Featured',
            'priority_level' => 'Priority Level',
            'category' => 'Category',
            'subcategory' => 'Subcategory',
            'tags' => 'Tags',
            'location' => 'Location',
            'timezone' => 'Timezone',
            'language_requirements' => 'Language Requirements',
            'cultural_considerations' => 'Cultural Considerations',
            'legal_jurisdiction' => 'Legal Jurisdiction',
            'currency' => 'Currency',
            'user_id' => 'User',
            'mentor_id' => 'Mentor',
            'investor_id' => 'Investor',
            'student_id' => 'Student',
            'approved' => 'Approved',
            'approved_by' => 'Approved By',
            'rejection_reason' => 'Rejection Reason',
            'published_at' => 'Published At',
            'archived_at' => 'Archived At',
        ];
    }

    /**
     * Get the validation messages that apply to the request.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'title.required' => 'The project title is required.',
            'short_description.required' => 'A short description is required.',
            'description.required' => 'A full description is required.',
            'funding_amount_needed.numeric' => 'The funding amount must be a number.',
            'funding_amount_needed.min' => 'The funding amount cannot be negative.',
            'equity_offered.max' => 'The equity offered cannot exceed 100%.',
            'expected_roi.max' => 'The expected ROI cannot exceed 1000%.',
            'timeline.min' => 'The timeline must be at least 1 month.',
            'timeline.max' => 'The timeline cannot exceed 120 months.',
            'team_size.min' => 'The team size must be at least 1.',
            'team_size.max' => 'The team size cannot exceed 1000.',
            'founder_experience.max' => 'The founder experience cannot exceed 50 years.',
            'growth_potential.max' => 'The growth potential cannot exceed 1000%.',
            'status.in' => 'The selected status is invalid.',
            'priority_level.in' => 'The selected priority level is invalid.',
            'currency.size' => 'The currency must be exactly 3 characters.',
            'user_id.exists' => 'The selected user does not exist.',
            'mentor_id.exists' => 'The selected mentor does not exist.',
            'investor_id.exists' => 'The selected investor does not exist.',
            'student_id.exists' => 'The selected student does not exist.',
            'approved_by.exists' => 'The selected approver does not exist.',
            
            // File upload validation messages
            'project_images.file' => 'The project image must be a valid file.',
            'project_images.mimes' => 'The project image must be a file of type: jpeg, jpg, png, gif, webp.',
            'project_images.max' => 'The project image may not be larger than 2MB.',
            'presentation_file.file' => 'The presentation file must be a valid file.',
            'presentation_file.mimes' => 'The presentation file must be a file of type: pdf, ppt, pptx, doc, docx.',
            'presentation_file.max' => 'The presentation file may not be larger than 10MB.',
            'business_plan.file' => 'The business plan must be a valid file.',
            'business_plan.mimes' => 'The business plan must be a file of type: pdf, doc, docx.',
            'business_plan.max' => 'The business plan may not be larger than 10MB.',
            'financial_model.file' => 'The financial model must be a valid file.',
            'financial_model.mimes' => 'The financial model must be a file of type: xlsx, xls, csv, pdf.',
            'financial_model.max' => 'The financial model may not be larger than 10MB.',
        ];
    }
}

