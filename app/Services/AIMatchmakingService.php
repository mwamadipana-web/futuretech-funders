<?php

namespace App\Services;

use App\Models\User;
use App\Models\Student;
use App\Models\Mentor;
use App\Models\Investor;
use App\Models\Project;
use App\Models\Rating;
use Illuminate\Support\Facades\Log;

class AIMatchmakingService
{
    /**
     * Get AI-powered matches for a user
     */
    public function getMatches(User $user, int $limit = 10): array
    {
        $matches = [];
        
        switch ($user->user_type) {
            case 'student':
                $matches = $this->getMatchesForStudent($user, $limit);
                break;
            case 'mentor':
                $matches = $this->getMatchesForMentor($user, $limit);
                break;
            case 'investor':
                $matches = $this->getMatchesForInvestor($user, $limit);
                break;
        }
        
        return $this->sortMatchesByScore($matches);
    }
    
    /**
     * Get matches for a student
     */
    private function getMatchesForStudent(User $student, int $limit): array
    {
        $studentProfile = $student->student;
        if (!$studentProfile) {
            return [];
        }
        
        $matches = [];
        
        // Find matching mentors
        $mentors = Mentor::with('user')->get();
        foreach ($mentors as $mentor) {
            $score = $this->calculateStudentMentorScore($studentProfile, $mentor);
            if ($score > 0.3) { // Minimum threshold
                $matches[] = [
                    'user' => $mentor->user,
                    'profile' => $mentor,
                    'type' => 'mentor',
                    'score' => $score,
                    'reasons' => $this->getStudentMentorMatchReasons($studentProfile, $mentor)
                ];
            }
        }
        
        // Find matching investors
        $investors = Investor::with('user')->get();
        foreach ($investors as $investor) {
            $score = $this->calculateStudentInvestorScore($studentProfile, $investor);
            if ($score > 0.3) {
                $matches[] = [
                    'user' => $investor->user,
                    'profile' => $investor,
                    'type' => 'investor',
                    'score' => $score,
                    'reasons' => $this->getStudentInvestorMatchReasons($studentProfile, $investor)
                ];
            }
        }
        
        return array_slice($matches, 0, $limit);
    }
    
    /**
     * Get matches for a mentor
     */
    private function getMatchesForMentor(User $mentor, int $limit): array
    {
        $mentorProfile = $mentor->mentor;
        if (!$mentorProfile) {
            return [];
        }
        
        $matches = [];
        
        // Find matching students
        $students = Student::with('user')->get();
        foreach ($students as $student) {
            $score = $this->calculateStudentMentorScore($student, $mentorProfile);
            if ($score > 0.3) {
                $matches[] = [
                    'user' => $student->user,
                    'profile' => $student,
                    'type' => 'student',
                    'score' => $score,
                    'reasons' => $this->getStudentMentorMatchReasons($student, $mentorProfile)
                ];
            }
        }
        
        // Find matching investors
        $investors = Investor::with('user')->get();
        foreach ($investors as $investor) {
            $score = $this->calculateMentorInvestorScore($mentorProfile, $investor);
            if ($score > 0.3) {
                $matches[] = [
                    'user' => $investor->user,
                    'profile' => $investor,
                    'type' => 'investor',
                    'score' => $score,
                    'reasons' => $this->getMentorInvestorMatchReasons($mentorProfile, $investor)
                ];
            }
        }
        
        return array_slice($matches, 0, $limit);
    }
    
    /**
     * Get matches for an investor
     */
    private function getMatchesForInvestor(User $investor, int $limit): array
    {
        $investorProfile = $investor->investor;
        if (!$investorProfile) {
            return [];
        }
        
        $matches = [];
        
        // Find matching students with projects
        $students = Student::with(['user', 'projects'])->get();
        foreach ($students as $student) {
            $score = $this->calculateStudentInvestorScore($student, $investorProfile);
            if ($score > 0.3) {
                $matches[] = [
                    'user' => $student->user,
                    'profile' => $student,
                    'type' => 'student',
                    'score' => $score,
                    'reasons' => $this->getStudentInvestorMatchReasons($student, $investorProfile)
                ];
            }
        }
        
        // Find matching mentors
        $mentors = Mentor::with('user')->get();
        foreach ($mentors as $mentor) {
            $score = $this->calculateMentorInvestorScore($mentor, $investorProfile);
            if ($score > 0.3) {
                $matches[] = [
                    'user' => $mentor->user,
                    'profile' => $mentor,
                    'type' => 'mentor',
                    'score' => $score,
                    'reasons' => $this->getMentorInvestorMatchReasons($mentor, $investorProfile)
                ];
            }
        }
        
        return array_slice($matches, 0, $limit);
    }
    
    /**
     * Calculate match score between student and mentor
     */
    public function calculateStudentMentorScore(Student $student, Mentor $mentor): float
    {
        $score = 0.0;
        $factors = 0;
        
        // Skills and expertise matching (40% weight)
        if ($student->skills && $mentor->areas_of_expertise) {
            $skillMatch = $this->calculateArraySimilarity($student->skills, $mentor->areas_of_expertise);
            $score += $skillMatch * 0.4;
            $factors++;
        }
        
        // Field of study and industry experience (30% weight)
        if ($student->field_of_study && $mentor->industry_experience) {
            $fieldMatch = $this->calculateFieldMatch($student->field_of_study, $mentor->industry_experience);
            $score += $fieldMatch * 0.3;
            $factors++;
        }
        
        // Interests and expertise overlap (20% weight)
        if ($student->interests && $mentor->areas_of_expertise) {
            $interestMatch = $this->calculateArraySimilarity($student->interests, $mentor->areas_of_expertise);
            $score += $interestMatch * 0.2;
            $factors++;
        }
        
        // Experience level bonus (10% weight)
        if ($mentor->years_of_experience) {
            $experienceBonus = min($mentor->years_of_experience / 20, 1.0); // Cap at 20 years
            $score += $experienceBonus * 0.1;
            $factors++;
        }
        
        return $score;
    }
    
    /**
     * Calculate match score between student and investor
     */
    public function calculateStudentInvestorScore(Student $student, Investor $investor): float
    {
        $score = 0.0;
        $factors = 0;
        
        // Project focus and investment focus matching (50% weight)
        $studentProjects = $student->projects;
        if ($studentProjects->count() > 0 && $investor->investment_focus) {
            $projectMatch = $this->calculateProjectInvestmentMatch($studentProjects, $investor->investment_focus);
            $score += $projectMatch * 0.5;
            $factors++;
        }
        
        // Skills and investment preferences (30% weight)
        if ($student->skills && $investor->investment_preferences) {
            $skillMatch = $this->calculateArraySimilarity($student->skills, $investor->investment_preferences);
            $score += $skillMatch * 0.3;
            $factors++;
        }
        
        // Field of study and investment focus (20% weight)
        if ($student->field_of_study && $investor->investment_focus) {
            $fieldMatch = $this->calculateFieldMatch($student->field_of_study, $investor->investment_focus);
            $score += $fieldMatch * 0.2;
            $factors++;
        }
        
        return $score;
    }
    
    /**
     * Calculate match score between mentor and investor
     */
    private function calculateMentorInvestorScore(Mentor $mentor, Investor $investor): float
    {
        $score = 0.0;
        $factors = 0;
        
        // Expertise and investment focus matching (60% weight)
        if ($mentor->areas_of_expertise && $investor->investment_focus) {
            $expertiseMatch = $this->calculateArraySimilarity($mentor->areas_of_expertise, $investor->investment_focus);
            $score += $expertiseMatch * 0.6;
            $factors++;
        }
        
        // Industry experience and investment preferences (40% weight)
        if ($mentor->industry_experience && $investor->investment_preferences) {
            $industryMatch = $this->calculateArraySimilarity($mentor->industry_experience, $investor->investment_preferences);
            $score += $industryMatch * 0.4;
            $factors++;
        }
        
        return $score;
    }
    
    /**
     * Calculate similarity between two arrays of strings
     */
    private function calculateArraySimilarity(array $array1, array $array2): float
    {
        if (empty($array1) || empty($array2)) {
            return 0.0;
        }
        
        $matches = 0;
        $total = count($array1);
        
        foreach ($array1 as $item1) {
            foreach ($array2 as $item2) {
                // Convert to string if not already
                $str1 = is_array($item1) ? implode(' ', $item1) : (string) $item1;
                $str2 = is_array($item2) ? implode(' ', $item2) : (string) $item2;
                
                if ($this->stringsSimilar($str1, $str2)) {
                    $matches++;
                    break;
                }
            }
        }
        
        // Return the percentage of matches from array1 that have matches in array2
        return $matches / $total;
    }
    
    /**
     * Check if two strings are similar (case-insensitive, partial match)
     */
    private function stringsSimilar(string $str1, string $str2): bool
    {
        $str1 = strtolower(trim($str1));
        $str2 = strtolower(trim($str2));
        
        // Exact match
        if ($str1 === $str2) {
            return true;
        }
        
        // Partial match (one contains the other)
        if (strpos($str1, $str2) !== false || strpos($str2, $str1) !== false) {
            return true;
        }
        
        // Similar words (for compound terms)
        $words1 = explode(' ', $str1);
        $words2 = explode(' ', $str2);
        
        foreach ($words1 as $word1) {
            foreach ($words2 as $word2) {
                if (strlen($word1) > 3 && strlen($word2) > 3 && 
                    (strpos($word1, $word2) !== false || strpos($word2, $word1) !== false)) {
                    return true;
                }
            }
        }
        
        return false;
    }
    
    /**
     * Calculate field match between a field and an array of fields
     */
    private function calculateFieldMatch(string $field, array $fields): float
    {
        foreach ($fields as $f) {
            if ($this->stringsSimilar($field, $f)) {
                return 1.0;
            }
        }
        return 0.0;
    }
    
    /**
     * Calculate project-investment focus match
     */
    private function calculateProjectInvestmentMatch($projects, array $investmentFocus): float
    {
        if ($projects->count() === 0) {
            return 0.0;
        }
        
        $totalScore = 0.0;
        $projectCount = $projects->count();
        
        foreach ($projects as $project) {
            $projectScore = 0.0;
            if ($project->category) {
                // Check if the project category matches any of the investment focus areas
                foreach ($investmentFocus as $focus) {
                    if ($this->stringsSimilar($project->category, $focus)) {
                        $projectScore = 1.0;
                        break;
                    }
                }
            }
            $totalScore += $projectScore;
        }
        
        return $totalScore / $projectCount;
    }
    
    /**
     * Get match reasons for student-mentor pairing
     */
    private function getStudentMentorMatchReasons(Student $student, Mentor $mentor): array
    {
        $reasons = [];
        
        if ($student->skills && $mentor->areas_of_expertise) {
            $commonSkills = $this->findCommonItems($student->skills, $mentor->areas_of_expertise);
            if (!empty($commonSkills)) {
                $reasons[] = "Shared expertise in: " . implode(', ', $commonSkills);
            }
        }
        
        if ($student->field_of_study && $mentor->industry_experience) {
            $fieldMatch = $this->findFieldMatch($student->field_of_study, $mentor->industry_experience);
            if ($fieldMatch) {
                $reasons[] = "Mentor has experience in your field: {$fieldMatch}";
            }
        }
        
        if ($mentor->years_of_experience) {
            $reasons[] = "Mentor has {$mentor->years_of_experience} years of experience";
        }
        
        return $reasons;
    }
    
    /**
     * Get match reasons for student-investor pairing
     */
    private function getStudentInvestorMatchReasons(Student $student, Investor $investor): array
    {
        $reasons = [];
        
        if ($student->projects->count() > 0 && $investor->investment_focus) {
            $reasons[] = "Investor interested in your project categories";
        }
        
        if ($student->skills && $investor->investment_preferences) {
            $commonSkills = $this->findCommonItems($student->skills, $investor->investment_preferences);
            if (!empty($commonSkills)) {
                $reasons[] = "Investor values your skills: " . implode(', ', $commonSkills);
            }
        }
        
        if ($investor->is_verified) {
            $reasons[] = "Verified investor";
        }
        
        return $reasons;
    }
    
    /**
     * Get match reasons for mentor-investor pairing
     */
    private function getMentorInvestorMatchReasons(Mentor $mentor, Investor $investor): array
    {
        $reasons = [];
        
        if ($mentor->areas_of_expertise && $investor->investment_focus) {
            $commonAreas = $this->findCommonItems($mentor->areas_of_expertise, $investor->investment_focus);
            if (!empty($commonAreas)) {
                $reasons[] = "Shared focus areas: " . implode(', ', $commonAreas);
            }
        }
        
        if ($mentor->years_of_experience) {
            $reasons[] = "Mentor with {$mentor->years_of_experience} years of experience";
        }
        
        if ($investor->is_verified) {
            $reasons[] = "Verified investor";
        }
        
        return $reasons;
    }
    
    /**
     * Find common items between two arrays
     */
    private function findCommonItems(array $array1, array $array2): array
    {
        $common = [];
        foreach ($array1 as $item1) {
            foreach ($array2 as $item2) {
                if ($this->stringsSimilar($item1, $item2)) {
                    $common[] = $item1;
                    break;
                }
            }
        }
        return array_unique($common);
    }
    
    /**
     * Find field match between a field and an array of fields
     */
    private function findFieldMatch(string $field, array $fields): ?string
    {
        foreach ($fields as $f) {
            if ($this->stringsSimilar($field, $f)) {
                return $f;
            }
        }
        return null;
    }
    
    /**
     * Sort matches by score (highest first)
     */
    private function sortMatchesByScore(array $matches): array
    {
        usort($matches, function ($a, $b) {
            return $b['score'] <=> $a['score'];
        });
        
        return $matches;
    }
    
    /**
     * Get match statistics for a user
     */
    public function getMatchStatistics(User $user): array
    {
        $matches = $this->getMatches($user, 100); // Get more matches for stats
        
        $stats = [
            'total_matches' => count($matches),
            'high_quality_matches' => count(array_filter($matches, fn($m) => $m['score'] > 0.7)),
            'average_score' => count($matches) > 0 ? array_sum(array_column($matches, 'score')) / count($matches) : 0,
            'match_types' => []
        ];
        
        // Count by type
        foreach ($matches as $match) {
            $type = $match['type'];
            if (!isset($stats['match_types'][$type])) {
                $stats['match_types'][$type] = 0;
            }
            $stats['match_types'][$type]++;
        }
        
        return $stats;
    }
}
