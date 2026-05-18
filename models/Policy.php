<?php
require_once __DIR__ . '/../config/database.php';

class Policy
{
    public function get()
    {
        global $conn;
        $result = $conn->query("SELECT * FROM policies WHERE id = 1");

        if ($result->num_rows == 0) {
            $conn->query("INSERT INTO policies (id, max_jobs_per_employer, max_applications_per_seeker, resume_visibility_default)
                          VALUES (1, 10, 20, 'public')");
            $result = $conn->query("SELECT * FROM policies WHERE id = 1");
        }

        return $result->fetch_assoc();
    }

    public function update($maxJobs, $maxApplications, $visibility)
    {
        global $conn;
        $stmt = $conn->prepare("UPDATE policies
                                SET max_jobs_per_employer = ?,
                                    max_applications_per_seeker = ?,
                                    resume_visibility_default = ?
                                WHERE id = 1");
        $stmt->bind_param("iis", $maxJobs, $maxApplications, $visibility);
        $stmt->execute();
    }
}
?>