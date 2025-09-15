<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Student;
use App\Models\Mentor;
use App\Models\Investor;
use App\Models\Project;
use App\Models\UserMatch;
use Illuminate\Support\Facades\Hash;
use Faker\Factory as Faker;

class MLTrainingDataSeeder extends Seeder
{
    private $faker;

    public function __construct()
    {
        $this->faker = Faker::create();
    }

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('Creating ML training data...');

        // Create users with rich profiles
        $this->createStudents(50);
        $this->createMentors(30);
        $this->createInvestors(20);
        
        // Create projects with detailed descriptions
        $this->createProjects(100);
        
        // Create existing matches for training
        $this->createTrainingMatches(200);

        $this->command->info('ML training data created successfully!');
    }

    private function createStudents(int $count): void
    {
        $this->command->info("Creating {$count} students...");

        $fields = [
            'Computer Science', 'Engineering', 'Business Administration', 'Data Science',
            'Artificial Intelligence', 'Cybersecurity', 'Software Engineering', 'Information Technology',
            'Digital Marketing', 'Finance', 'Economics', 'Mathematics', 'Physics', 'Chemistry',
            'Biology', 'Environmental Science', 'Psychology', 'Design', 'Media Studies'
        ];

        $universities = [
            'Harvard University', 'MIT', 'Stanford University', 'UC Berkeley', 'Carnegie Mellon',
            'University of Chicago', 'Yale University', 'Princeton University', 'Columbia University',
            'University of Pennsylvania', 'Cornell University', 'Duke University', 'Northwestern University',
            'Johns Hopkins University', 'Vanderbilt University', 'Rice University', 'Washington University',
            'Emory University', 'Georgetown University', 'University of Notre Dame'
        ];

        for ($i = 0; $i < $count; $i++) {
            $user = User::create([
                'name' => $this->faker->name(),
                'email' => $this->faker->unique()->safeEmail(),
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
                'user_type' => 'student',
                'created_at' => $this->faker->dateTimeBetween('-2 years', 'now'),
            ]);

            Student::create([
                'user_id' => $user->id,
                'first_name' => $this->faker->firstName(),
                'last_name' => $this->faker->lastName(),
                'date_of_birth' => $this->faker->date('Y-m-d', '2005-01-01'),
                'gender' => $this->faker->randomElement(['Male', 'Female', 'Other']),
                'education_level' => $this->faker->randomElement(['Undergraduate', 'Graduate', 'PhD']),
                'field_of_study' => $this->faker->randomElement($fields),
                'university' => $this->faker->randomElement($universities),
                'graduation_year' => $this->faker->numberBetween(2024, 2027),
                'bio' => $this->generateStudentBio(),
                'profile_picture' => $this->faker->imageUrl(400, 400, 'people'),
                'linkedin_profile' => 'https://linkedin.com/in/' . $this->faker->userName(),
                'github_profile' => 'https://github.com/' . $this->faker->userName(),
                'website' => $this->faker->optional(0.7)->url(),
                'skills' => $this->generateSkills(),
                'interests' => $this->generateInterests(),
            ]);
        }
    }

    private function createMentors(int $count): void
    {
        $this->command->info("Creating {$count} mentors...");

        $companies = [
            'Google', 'Microsoft', 'Apple', 'Amazon', 'Meta', 'Tesla', 'Netflix', 'Uber',
            'Airbnb', 'Spotify', 'Twitter', 'LinkedIn', 'Salesforce', 'Oracle', 'IBM',
            'Intel', 'NVIDIA', 'Adobe', 'PayPal', 'Stripe', 'Shopify', 'Square',
            'Dropbox', 'Slack', 'Zoom', 'Atlassian', 'GitHub', 'GitLab', 'MongoDB',
            'Redis', 'Docker', 'Kubernetes', 'AWS', 'Azure', 'GCP'
        ];

        $jobTitles = [
            'Senior Software Engineer', 'Principal Engineer', 'Engineering Manager',
            'Technical Lead', 'Senior Data Scientist', 'Machine Learning Engineer',
            'DevOps Engineer', 'Product Manager', 'Senior Product Manager',
            'VP of Engineering', 'CTO', 'Head of Engineering', 'Senior Architect',
            'Solutions Architect', 'Cloud Architect', 'Security Engineer',
            'Senior UX Designer', 'Product Designer', 'Research Scientist',
            'AI Research Scientist', 'Data Engineer', 'Senior Analyst'
        ];

        for ($i = 0; $i < $count; $i++) {
            $user = User::create([
                'name' => $this->faker->name(),
                'email' => $this->faker->unique()->safeEmail(),
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
                'user_type' => 'mentor',
                'created_at' => $this->faker->dateTimeBetween('-3 years', 'now'),
            ]);

            Mentor::create([
                'user_id' => $user->id,
                'first_name' => $this->faker->firstName(),
                'last_name' => $this->faker->lastName(),
                'company_name' => $this->faker->randomElement($companies),
                'job_title' => $this->faker->randomElement($jobTitles),
                'bio' => $this->generateMentorBio(),
                'profile_picture' => $this->faker->imageUrl(400, 400, 'people'),
                'linkedin_profile' => 'https://linkedin.com/in/' . $this->faker->userName(),
                'website' => $this->faker->optional(0.8)->url(),
                'areas_of_expertise' => $this->generateExpertise(),
                'industry_experience' => $this->generateIndustryExperience(),
                'years_of_experience' => $this->faker->numberBetween(5, 25),
                'availability' => $this->faker->randomElement(['1-2 hours per week', '2-4 hours per week', 'Flexible', '5+ hours per week']),
            ]);
        }
    }

    private function createInvestors(int $count): void
    {
        $this->command->info("Creating {$count} investors...");

        $companies = [
            'Sequoia Capital', 'Andreessen Horowitz', 'Kleiner Perkins', 'Accel Partners',
            'Benchmark Capital', 'Greylock Partners', 'First Round Capital', 'Union Square Ventures',
            'Index Ventures', 'Bessemer Venture Partners', 'General Catalyst', 'Lightspeed Venture Partners',
            'NEA', 'GV (Google Ventures)', 'Intel Capital', 'Microsoft Ventures',
            'Salesforce Ventures', 'Samsung Ventures', 'Qualcomm Ventures', 'Cisco Investments',
            'IBM Ventures', 'Oracle Ventures', 'SAP Ventures', 'Autodesk Ventures'
        ];

        $jobTitles = [
            'Managing Partner', 'General Partner', 'Partner', 'Principal',
            'Vice President', 'Investment Director', 'Senior Associate', 'Associate',
            'Investment Manager', 'Portfolio Manager', 'Investment Analyst',
            'Venture Partner', 'Operating Partner', 'Entrepreneur in Residence'
        ];

        for ($i = 0; $i < $count; $i++) {
            $user = User::create([
                'name' => $this->faker->name(),
                'email' => $this->faker->unique()->safeEmail(),
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
                'user_type' => 'investor',
                'created_at' => $this->faker->dateTimeBetween('-3 years', 'now'),
            ]);

            Investor::create([
                'user_id' => $user->id,
                'first_name' => $this->faker->firstName(),
                'last_name' => $this->faker->lastName(),
                'company_name' => $this->faker->randomElement($companies),
                'job_title' => $this->faker->randomElement($jobTitles),
                'bio' => $this->generateInvestorBio(),
                'profile_picture' => $this->faker->imageUrl(400, 400, 'people'),
                'linkedin_profile' => 'https://linkedin.com/in/' . $this->faker->userName(),
                'website' => $this->faker->optional(0.9)->url(),
                'investment_focus' => $this->generateInvestmentFocus(),
                'investment_stage' => $this->faker->randomElement(['Seed', 'Series A', 'Series B', 'Series C+', 'Growth', 'All Stages']),
                'min_investment_amount' => $this->faker->numberBetween(10000, 100000),
                'max_investment_amount' => $this->faker->numberBetween(100000, 10000000),
                'investment_range' => $this->faker->randomElement(['$10K - $100K', '$100K - $1M', '$1M - $10M', '$10M+']),
                'investment_preferences' => $this->generateInvestmentPreferences(),
                'previously_invested_in' => $this->generateInvestmentFocus(),
                'is_verified' => $this->faker->boolean(90),
                'is_active' => true,
                'total_investments' => $this->faker->numberBetween(5, 100),
                'average_rating' => $this->faker->randomFloat(1, 3.5, 5.0),
            ]);
        }
    }

    private function createProjects(int $count): void
    {
        $this->command->info("Creating {$count} projects...");

        $students = Student::with('user')->get();
        $categories = [
            'Technology', 'Healthcare', 'Education', 'Environment', 'Finance',
            'E-commerce', 'Social Media', 'Gaming', 'AI/ML', 'Blockchain',
            'IoT', 'Cybersecurity', 'Mobile Apps', 'Web Development', 'Data Analytics'
        ];

        $stages = ['Idea', 'Prototype', 'MVP', 'Beta', 'Launch', 'Growth'];
        $statuses = ['draft', 'pending', 'active', 'funded', 'completed', 'archived'];

        for ($i = 0; $i < $count; $i++) {
            $student = $students->random();
            
            $project = new Project();
            $project->student_id = $student->id;
            $project->user_id = $student->user_id;
            $project->title = $this->generateProjectTitle();
            $project->description = $this->generateProjectDescription();
            $project->short_description = $this->faker->sentence(15);
            $project->problem_statement = $this->generateProblemStatement();
            $project->solution_overview = $this->generateSolutionOverview();
            $project->target_market = $this->generateTargetMarket();
            $project->business_model = $this->generateBusinessModel();
            $project->category = $this->faker->randomElement($categories);
            $project->technology_stack = $this->generateTechnologyStack();
            $project->development_stage = $this->faker->randomElement($stages);
            $project->funding_amount_needed = $this->faker->numberBetween(10000, 500000);
            $project->funding_stage = $this->faker->randomElement(['Pre-seed', 'Seed', 'Series A']);
            $project->timeline = $this->faker->numberBetween(3, 24);
            $project->team_size = $this->faker->numberBetween(1, 10);
            $project->status = $this->faker->randomElement($statuses);
            $project->cover_photo = $this->faker->imageUrl(800, 600, 'business');
            $project->images = json_encode([
                $this->faker->imageUrl(800, 600, 'business'),
                $this->faker->imageUrl(800, 600, 'business'),
                $this->faker->imageUrl(800, 600, 'business')
            ]);
            $project->created_at = $this->faker->dateTimeBetween('-1 year', 'now');
            $project->save();
            
            // Generate unique slug after creation
            $project->slug = \Str::slug($project->title) . '-' . $project->id;
            $project->save();
        }
    }

    private function createTrainingMatches(int $count): void
    {
        $this->command->info("Creating {$count} training matches...");

        $users = User::all();
        $matchTypes = ['student-mentor', 'student-investor', 'mentor-investor'];

        for ($i = 0; $i < $count; $i++) {
            $user1 = $users->random();
            $user2 = $users->where('id', '!=', $user1->id)->random();

            // Ensure we have different user types for meaningful matches
            if ($user1->user_type === $user2->user_type) {
                continue;
            }

            $matchType = $this->determineMatchType($user1->user_type, $user2->user_type);
            
            \App\Models\UserMatch::create([
                'user1_id' => $user1->id,
                'user2_id' => $user2->id,
                'match_score' => $this->faker->randomFloat(2, 0.3, 0.95),
                'match_reasons' => $this->generateMatchReasons($matchType),
                'match_type' => $matchType,
                'is_active' => true,
                'user1_liked' => $this->faker->boolean(60),
                'user2_liked' => $this->faker->boolean(40),
                'is_mutual' => $this->faker->boolean(25),

                'created_at' => $this->faker->dateTimeBetween('-6 months', 'now'),
                'last_interaction_at' => $this->faker->dateTimeBetween('-1 month', 'now'),
            ]);
        }
    }

    private function generateStudentBio(): string
    {
        $templates = [
            "I'm a passionate {field} student at {university} with a strong interest in {interest}. I love working on {skill} projects and am always eager to learn new technologies. My goal is to {goal}.",
            "As a {field} major, I'm fascinated by {interest} and enjoy building {skill} applications. I'm currently working on {project_type} and looking forward to {goal}.",
            "I'm an ambitious {field} student who loves {interest}. With experience in {skill}, I'm passionate about {goal} and always looking for new challenges.",
        ];

        $field = $this->faker->randomElement(['Computer Science', 'Engineering', 'Data Science', 'Business']);
        $university = $this->faker->randomElement(['MIT', 'Stanford', 'Harvard', 'UC Berkeley']);
        $interest = $this->faker->randomElement(['artificial intelligence', 'web development', 'mobile apps', 'data analytics']);
        $skill = $this->faker->randomElement(['Python', 'JavaScript', 'React', 'machine learning']);
        $goal = $this->faker->randomElement(['build innovative solutions', 'start my own company', 'work at a tech giant', 'make a positive impact']);
        $project_type = $this->faker->randomElement(['mobile apps', 'web applications', 'AI projects', 'data analysis tools']);

        $template = $this->faker->randomElement($templates);
        return str_replace(['{field}', '{university}', '{interest}', '{skill}', '{goal}', '{project_type}'], 
                          [$field, $university, $interest, $skill, $goal, $project_type], $template);
    }

    private function generateMentorBio(): string
    {
        $templates = [
            "I'm a {title} at {company} with {years} years of experience in {expertise}. I'm passionate about mentoring the next generation of {field} professionals and helping them {goal}.",
            "As a {title}, I've led {achievement} and now enjoy sharing my knowledge with aspiring {field} professionals. I specialize in {expertise} and love helping others {goal}.",
            "With {years} years in {industry}, I've worked on {achievement} and now focus on mentoring. I'm particularly interested in {expertise} and helping others {goal}.",
        ];

        $title = $this->faker->randomElement(['Senior Engineer', 'Principal Engineer', 'Engineering Manager', 'CTO']);
        $company = $this->faker->randomElement(['Google', 'Microsoft', 'Apple', 'Amazon']);
        $years = $this->faker->numberBetween(5, 20);
        $expertise = $this->faker->randomElement(['software architecture', 'machine learning', 'cloud computing', 'mobile development']);
        $field = $this->faker->randomElement(['software engineering', 'data science', 'product management', 'design']);
        $goal = $this->faker->randomElement(['achieve their career goals', 'build amazing products', 'grow their skills', 'navigate the tech industry']);
        $achievement = $this->faker->randomElement(['multiple successful products', 'large-scale systems', 'innovative solutions', 'high-performing teams']);
        $industry = $this->faker->randomElement(['technology', 'fintech', 'healthcare tech', 'e-commerce']);

        $template = $this->faker->randomElement($templates);
        return str_replace(['{title}', '{company}', '{years}', '{expertise}', '{field}', '{goal}', '{achievement}', '{industry}'], 
                          [$title, $company, $years, $expertise, $field, $goal, $achievement, $industry], $template);
    }

    private function generateInvestorBio(): string
    {
        $templates = [
            "I'm a {title} at {company} focused on {focus} investments. With {years} years of experience, I've helped {achievement} and am passionate about {interest}.",
            "As a {title}, I specialize in {focus} and have invested in {achievement}. I'm particularly interested in {interest} and love working with {type} entrepreneurs.",
            "With {years} years in venture capital, I focus on {focus} investments. I've been fortunate to work with {achievement} and am excited about {interest}.",
        ];

        $title = $this->faker->randomElement(['Partner', 'Principal', 'Managing Director', 'Investment Director']);
        $company = $this->faker->randomElement(['Sequoia Capital', 'Andreessen Horowitz', 'Kleiner Perkins', 'Accel Partners']);
        $focus = $this->faker->randomElement(['early-stage', 'growth-stage', 'B2B SaaS', 'consumer tech', 'fintech']);
        $years = $this->faker->numberBetween(5, 15);
        $achievement = $this->faker->randomElement(['multiple unicorn companies', 'successful exits', 'innovative startups', 'industry-leading companies']);
        $interest = $this->faker->randomElement(['emerging technologies', 'sustainable solutions', 'AI and machine learning', 'the future of work']);
        $type = $this->faker->randomElement(['ambitious', 'innovative', 'mission-driven', 'technical']);

        $template = $this->faker->randomElement($templates);
        return str_replace(['{title}', '{company}', '{years}', '{focus}', '{achievement}', '{interest}', '{type}'], 
                          [$title, $company, $years, $focus, $achievement, $interest, $type], $template);
    }

    private function generateSkills(): array
    {
        $allSkills = [
            'Python', 'JavaScript', 'Java', 'C++', 'C#', 'Go', 'Rust', 'Swift', 'Kotlin',
            'React', 'Vue.js', 'Angular', 'Node.js', 'Express', 'Django', 'Flask', 'Spring',
            'MySQL', 'PostgreSQL', 'MongoDB', 'Redis', 'Elasticsearch',
            'AWS', 'Azure', 'GCP', 'Docker', 'Kubernetes', 'Terraform',
            'Machine Learning', 'Deep Learning', 'TensorFlow', 'PyTorch', 'Scikit-learn',
            'Data Analysis', 'Pandas', 'NumPy', 'Matplotlib', 'Seaborn',
            'Git', 'GitHub', 'GitLab', 'CI/CD', 'Jenkins',
            'UI/UX Design', 'Figma', 'Sketch', 'Adobe Creative Suite',
            'Project Management', 'Agile', 'Scrum', 'Product Management'
        ];

        $count = $this->faker->numberBetween(3, min(8, count($allSkills)));
        return $this->faker->randomElements($allSkills, $count);
    }

    private function generateInterests(): array
    {
        $interests = [
            'Artificial Intelligence', 'Machine Learning', 'Web Development', 'Mobile Development',
            'Data Science', 'Cybersecurity', 'Blockchain', 'IoT', 'Cloud Computing',
            'Open Source', 'Startups', 'Entrepreneurship', 'Innovation', 'Technology Trends',
            'Sustainability', 'Social Impact', 'Education Technology', 'Healthcare Technology',
            'Fintech', 'E-commerce', 'Gaming', 'AR/VR', 'Robotics', 'Automation'
        ];

        $count = $this->faker->numberBetween(2, min(6, count($interests)));
        return $this->faker->randomElements($interests, $count);
    }

    private function generateExpertise(): array
    {
        $expertise = [
            'Software Architecture', 'System Design', 'Microservices', 'API Development',
            'Machine Learning', 'Data Engineering', 'Cloud Architecture', 'DevOps',
            'Mobile Development', 'Frontend Development', 'Backend Development',
            'Database Design', 'Security', 'Performance Optimization', 'Scalability',
            'Product Management', 'Team Leadership', 'Agile Development', 'Quality Assurance'
        ];

        $count = $this->faker->numberBetween(3, min(6, count($expertise)));
        return $this->faker->randomElements($expertise, $count);
    }

    private function generateIndustryExperience(): array
    {
        $industries = [
            'Technology', 'Fintech', 'Healthcare', 'E-commerce', 'Education',
            'Media & Entertainment', 'Gaming', 'Automotive', 'Aerospace',
            'Manufacturing', 'Retail', 'Real Estate', 'Energy', 'Telecommunications'
        ];

        $count = $this->faker->numberBetween(2, min(4, count($industries)));
        return $this->faker->randomElements($industries, $count);
    }

    private function generateInvestmentFocus(): array
    {
        $focus = [
            'Artificial Intelligence', 'Machine Learning', 'SaaS', 'B2B Software',
            'Fintech', 'Healthcare Technology', 'EdTech', 'E-commerce',
            'Mobile Apps', 'Cybersecurity', 'Blockchain', 'IoT',
            'Clean Technology', 'Biotechnology', 'Robotics', 'AR/VR'
        ];

        $count = $this->faker->numberBetween(2, min(5, count($focus)));
        return $this->faker->randomElements($focus, $count);
    }

    private function generateInvestmentPreferences(): array
    {
        $preferences = [
            'Early Stage', 'Growth Stage', 'B2B Focus', 'Consumer Focus',
            'Technical Founders', 'Scalable Business Models', 'Market Leaders',
            'Innovation', 'Social Impact', 'Sustainability', 'Emerging Markets'
        ];

        $count = $this->faker->numberBetween(3, min(6, count($preferences)));
        return $this->faker->randomElements($preferences, $count);
    }

    private function generateProjectTitle(): string
    {
        $templates = [
            '{Adjective} {Noun} Platform', '{Industry} {Solution} App', 'Smart {Domain} System',
            '{Technology} {Application}', '{Problem} {Solution}', 'AI-Powered {Service}',
            'Blockchain {Application}', 'IoT {Solution}', '{Service} Marketplace'
        ];

        $adjectives = ['Smart', 'Intelligent', 'Advanced', 'Next-Gen', 'Revolutionary', 'Innovative'];
        $nouns = ['Analytics', 'Dashboard', 'Platform', 'Network', 'Ecosystem', 'Hub'];
        $industries = ['Healthcare', 'Education', 'Finance', 'Retail', 'Transportation', 'Energy'];
        $solutions = ['Management', 'Optimization', 'Automation', 'Monitoring', 'Analytics', 'Platform'];
        $domains = ['Home', 'City', 'Office', 'Factory', 'Farm', 'Hospital'];
        $technologies = ['AI', 'ML', 'Blockchain', 'IoT', 'AR', 'VR'];
        $applications = ['Assistant', 'Tracker', 'Optimizer', 'Predictor', 'Analyzer', 'Manager'];
        $problems = ['Waste', 'Traffic', 'Pollution', 'Inefficiency', 'Cost', 'Time'];
        $services = ['Delivery', 'Cleaning', 'Maintenance', 'Security', 'Monitoring', 'Support'];

        $template = $this->faker->randomElement($templates);
        
        return str_replace([
            '{Adjective}', '{Noun}', '{Industry}', '{Solution}', '{Domain}',
            '{Technology}', '{Application}', '{Problem}', '{Service}'
        ], [
            $this->faker->randomElement($adjectives),
            $this->faker->randomElement($nouns),
            $this->faker->randomElement($industries),
            $this->faker->randomElement($solutions),
            $this->faker->randomElement($domains),
            $this->faker->randomElement($technologies),
            $this->faker->randomElement($applications),
            $this->faker->randomElement($problems),
            $this->faker->randomElement($services)
        ], $template);
    }

    private function generateProjectDescription(): string
    {
        return $this->faker->paragraphs(3, true);
    }

    private function generateProblemStatement(): string
    {
        return $this->faker->paragraphs(2, true);
    }

    private function generateSolutionOverview(): string
    {
        return $this->faker->paragraphs(2, true);
    }

    private function generateTargetMarket(): string
    {
        return $this->faker->paragraphs(1, true);
    }

    private function generateBusinessModel(): string
    {
        return $this->faker->paragraphs(1, true);
    }

    private function generateTechnologyStack(): array
    {
        $stacks = [
            ['React', 'Node.js', 'MongoDB', 'AWS'],
            ['Vue.js', 'Python', 'PostgreSQL', 'Docker'],
            ['Angular', 'Java', 'MySQL', 'Azure'],
            ['React Native', 'Express', 'Redis', 'GCP'],
            ['Flutter', 'Django', 'Elasticsearch', 'Kubernetes']
        ];

        return $this->faker->randomElement($stacks);
    }

    private function determineMatchType(string $type1, string $type2): string
    {
        $types = [$type1, $type2];
        sort($types);
        return implode('-', $types);
    }

    private function generateMatchReasons(string $matchType): array
    {
        $reasons = [
            'student-mentor' => [
                'Shared expertise in technology',
                'Mentor has relevant industry experience',
                'Skills alignment between student and mentor',
                'Mentor specializes in student\'s field of study',
                'Both interested in similar technologies'
            ],
            'student-investor' => [
                'Investor interested in student\'s project category',
                'Project aligns with investor\'s focus areas',
                'Student\'s skills match investor preferences',
                'Innovative solution in investor\'s domain',
                'Strong market potential identified'
            ],
            'mentor-investor' => [
                'Shared industry expertise',
                'Mentor\'s experience valuable for investor\'s portfolio',
                'Both focus on similar technology areas',
                'Mentor can help with due diligence',
                'Strategic partnership potential'
            ]
        ];

        $matchReasons = $reasons[$matchType] ?? ['Good compatibility match'];
        $count = $this->faker->numberBetween(1, min(3, count($matchReasons)));
        return $this->faker->randomElements($matchReasons, $count);
    }
}
