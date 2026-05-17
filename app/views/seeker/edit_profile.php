<!DOCTYPE html>
<html>
<head>
    <title>Edit Profile</title>
</head>
<body>

<h2>Edit Profile</h2>

<form method="POST" enctype="multipart/form-data">

    <label>Headline</label><br>
    <input type="text" name="headline"><br><br>

    <label>Summary</label><br>
    <textarea name="summary"></textarea><br><br>

    <label>Skills</label><br>
    <input type="text" name="skills"><br><br>

    <label>Years of Experience</label><br>
    <input type="number" name="years_experience"><br><br>

    <label>Education Level</label><br>
    <input type="text" name="education_level"><br><br>

    <label>Current Salary</label><br>
    <input type="number" name="current_salary"><br><br>

    <label>Expected Salary</label><br>
    <input type="number" name="expected_salary"><br><br>

    <label>Preferred Location</label><br>
    <input type="text" name="preferred_location"><br><br>

    <h3>Upload Resume (PDF only)</h3>
   <input type="file" name="resume"><br><br>

   <h3>Upload Profile Picture</h3>
   <input type="file" name="profile_pic"><br><br>

    <button type="submit" name="update_profile">
        Update Profile
    </button>

</form>

<br>

<a href="?page=dashboard">Back to Dashboard</a>

</body>
</html>