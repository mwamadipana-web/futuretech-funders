<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Student>
 */
class StudentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $universities = [
            'University of California, Berkeley', 'Stanford University', 'MIT', 'Harvard University',
            'University of Oxford', 'University of Cambridge', 'Imperial College London',
            'University of Toronto', 'University of British Columbia', 'McGill University',
            'University of Sydney', 'University of Melbourne', 'Australian National University',
            'National University of Singapore', 'University of Hong Kong', 'Tsinghua University',
            'University of Tokyo', 'Seoul National University', 'KAIST', 'IIT Bombay'
        ];

        $fieldsOfStudy = [
            'Computer Science', 'Engineering', 'Business Administration', 'Data Science',
            'Artificial Intelligence', 'Cybersecurity', 'Software Engineering', 'Information Technology',
            'Electrical Engineering', 'Mechanical Engineering', 'Biotechnology', 'Environmental Science',
            'Economics', 'Finance', 'Marketing', 'Entrepreneurship', 'Design', 'Architecture',
            'Medicine', 'Psychology', 'Mathematics', 'Physics', 'Chemistry', 'Biology'
        ];

        $skills = [
            ['Python', 'Machine Learning', 'Data Analysis'],
            ['JavaScript', 'React', 'Node.js'],
            ['Java', 'Spring Boot', 'Microservices'],
            ['C++', 'Game Development', 'Computer Graphics'],
            ['Swift', 'iOS Development', 'Mobile Apps'],
            ['PHP', 'Laravel', 'Web Development'],
            ['Go', 'Cloud Computing', 'DevOps'],
            ['Rust', 'Systems Programming', 'Performance'],
            ['TypeScript', 'Angular', 'Full Stack'],
            ['Ruby', 'Rails', 'API Development'],
            ['Scala', 'Big Data', 'Apache Spark'],
            ['Kotlin', 'Android Development', 'Mobile'],
            ['C#', '.NET', 'Desktop Applications'],
            ['SQL', 'Database Design', 'Data Modeling'],
            ['Docker', 'Kubernetes', 'Containerization']
        ];

        $interests = [
            ['AI/ML', 'Robotics', 'Innovation'],
            ['Web Development', 'UI/UX', 'Startups'],
            ['Cybersecurity', 'Ethical Hacking', 'Privacy'],
            ['Blockchain', 'Cryptocurrency', 'DeFi'],
            ['Gaming', 'VR/AR', 'Entertainment'],
            ['Healthcare', 'Biotech', 'Medical Devices'],
            ['Sustainability', 'Clean Energy', 'Climate Tech'],
            ['Fintech', 'Digital Banking', 'Payments'],
            ['EdTech', 'Online Learning', 'Education'],
            ['E-commerce', 'Digital Marketing', 'Retail Tech']
        ];

        $selectedSkills = $this->faker->randomElement($skills);
        $selectedInterests = $this->faker->randomElement($interests);

        return [
            'user_id' => \App\Models\User::factory(),
            'first_name' => $this->faker->firstName,
            'last_name' => $this->faker->lastName,
            'date_of_birth' => $this->faker->dateTimeBetween('-25 years', '-18 years'),
            'gender' => $this->faker->randomElement(['male', 'female', 'other']),
            'education_level' => $this->faker->randomElement(['High School', 'Bachelor\'s', 'Master\'s', 'PhD']),
            'field_of_study' => $this->faker->randomElement($fieldsOfStudy),
            'university' => $this->faker->randomElement($universities),
            'graduation_year' => $this->faker->numberBetween(date('Y'), date('Y') + 4),
            'bio' => $this->generateStudentBio(),
            'profile_picture' => null, // We'll use default images
            'linkedin_profile' => 'https://www.linkedin.com/in/' . strtolower($this->faker->firstName . '-' . $this->faker->lastName . '-' . $this->faker->randomNumber(3)),
            'github_profile' => 'https://github.com/' . $this->faker->userName,
            'website' => $this->faker->boolean(30) ? $this->faker->url : null,
            'skills' => $selectedSkills,
            'interests' => $selectedInterests,
        ];
    }

    private function generateStudentBio(): string
    {
        $bios = [
            "Passionate student with a keen interest in technology and innovation. I love working on projects that solve real-world problems and am always eager to learn new technologies and methodologies.",
            "Dedicated to creating impactful solutions through technology. I enjoy collaborating with others on innovative projects and am particularly interested in the intersection of technology and social impact.",
            "Enthusiastic about software development and emerging technologies. I'm constantly exploring new frameworks and tools to build better, more efficient applications.",
            "Focused on developing practical skills through hands-on projects. I believe in the power of technology to transform industries and improve people's lives.",
            "Committed to continuous learning and growth in the tech field. I enjoy tackling complex problems and turning ideas into working solutions.",
            "Interested in both the technical and business aspects of technology. I'm passionate about entrepreneurship and creating products that people actually want to use.",
            "Dedicated to mastering the fundamentals of computer science while exploring cutting-edge technologies. I love the challenge of building scalable, maintainable systems.",
            "Passionate about user experience and creating intuitive, accessible applications. I believe great technology should be both powerful and easy to use."
        ];

        return $this->faker->randomElement($bios);
    }
}
