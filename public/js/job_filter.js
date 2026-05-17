function filterJobs() {
    let keyword = document.getElementById("keyword").value;
    let location = document.getElementById("location").value;
    let jobType = document.getElementById("job_type").value;
    let experience = document.getElementById("experience_level").value;

    let xhr = new XMLHttpRequest();

    xhr.open(
        "GET",
        "index.php?page=ajax_filter_jobs&keyword=" + keyword +
        "&location=" + location +
        "&job_type=" + jobType +
        "&experience_level=" + experience,
        true
    );

    xhr.onload = function () {
        if (this.status == 200) {
            document.getElementById("jobs_list").innerHTML = this.responseText;
        }
    };

    xhr.send();
}