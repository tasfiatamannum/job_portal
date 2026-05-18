<?php
session_start();

require_once __DIR__.'/../models/User.php';
require_once __DIR__.'/../models/Category.php';
require_once __DIR__.'/../models/Complaint.php';
require_once __DIR__.'/../models/Job.php';
require_once __DIR__.'/../models/Announcement.php';
require_once __DIR__.'/../models/Policy.php';

class AdminController {

    private function check() {
        if (!isset($_SESSION['admin'])) {
            header('Location: index.php');
            exit();
        }
    }

    function loginPage() {
        include __DIR__.'/../views/admin/login.php';
    }

    function login() {
        $u = new User();
        $r = $u->login($_POST['email'], $_POST['password']);
        if ($r->num_rows > 0) {
            $_SESSION['admin'] = $_POST['email'];
            header('Location: index.php?action=dashboard');
        } else {
            echo 'Invalid Login';
        }
    }

    function logout() {
        session_destroy();
        header('Location: index.php');
    }

    function dashboard() {
        $this->check();
        $u = new User();
        $j = new Job();
        $c = new Category();
        $p = new Complaint();

        $totalUsers = $u->countUsers();
        $totalJobs = $j->countActiveJobs();
        $totalCategories = $c->countCategories();
        $openComplaints = $p->countComplaints();
        $pendingVerifications = $u->pendingVerifications();

        include __DIR__.'/../views/admin/dashboard.php';
    }

    function categories() {
        $this->check();
        $categories = (new Category())->getAll();
        include __DIR__.'/../views/admin/categories.php';
    }

    function addCategory() {
        $this->check();
        (new Category())->add($_POST['name'], $_POST['description'] ?? '');
        header('Location: index.php?action=categories');
    }

    function deleteCategory() {
        $this->check();
        (new Category())->delete($_GET['id']);
        header('Location: index.php?action=categories');
    }

    function complaints() {
        $this->check();
        $complaints = (new Complaint())->getAll();
        include __DIR__.'/../views/admin/complaints.php';
    }

    function resolveComplaint() {
        $this->check();
        (new Complaint())->resolve($_GET['id']);
        header('Location: index.php?action=complaints');
    }

    function employers() { $this->users('employer'); }
    function recruiters() { $this->users('recruiter'); }
    function seekers() { $this->users('seeker'); }

    private function users($role) {
        $this->check();
        $users = (new User())->getByRole($role);
        $pageTitle = ucfirst($role).' Management';
        include __DIR__.'/../views/admin/users.php';
    }

    function approveUser() {
        $this->check();
        (new User())->approve($_GET['id']);
        header('Location: '.$_SERVER['HTTP_REFERER']);
    }

    function toggleUser() {
        $this->check();
        (new User())->toggle($_GET['id']);
        header('Location: '.$_SERVER['HTTP_REFERER']);
    }

    function jobs() {
        $this->check();
        $jobs = (new Job())->getAll();
        include __DIR__.'/../views/admin/jobs.php';
    }

    function toggleFeatured() {
        $this->check();
        (new Job())->toggleFeatured($_GET['id']);
        header('Location: index.php?action=jobs');
    }

    function deleteJob() {
        $this->check();
        (new Job())->delete($_GET['id']);
        header('Location: index.php?action=jobs');
    }

    public function announcements() {
        $this->check();
        $announcementModel = new Announcement();
        $announcements = $announcementModel->getAll();
        include __DIR__ . '/../views/admin/announcements.php';
    }

    public function addAnnouncement() {
        $this->check();
        $announcementModel = new Announcement();
        $announcementModel->add($_POST['title'], $_POST['message']);
        header('Location: index.php?action=announcements');
    }

    public function policies() {
        $this->check();
        $policyModel = new Policy();
        $policy = $policyModel->get();
        include __DIR__ . '/../views/admin/policies.php';
    }

    public function savePolicies() {
        $this->check();
        $policyModel = new Policy();
        $policyModel->update(
            $_POST['max_jobs'],
            $_POST['max_applications'],
            $_POST['visibility']
        );
        header('Location: index.php?action=policies');
    }

    public function report() {
        $this->check();

        $userModel = new User();
        $jobModel = new Job();
        $categoryModel = new Category();
        $complaintModel = new Complaint();

        $totalUsers = $userModel->countUsers();
        $totalJobs = $jobModel->countActiveJobs();
        $totalCategories = $categoryModel->countCategories();
        $openComplaints = $complaintModel->countComplaints();
        $pendingVerifications = $userModel->pendingVerifications();

        include __DIR__ . '/../views/admin/report.php';
    }
}
?>