function changeStatus(status, id){

    var xhr = new XMLHttpRequest();

    xhr.open(
        "POST",
        "http://localhost/job_portal/public/update_application_status.php",
        true
    );

    xhr.setRequestHeader(
        "Content-type",
        "application/x-www-form-urlencoded"
    );

    xhr.onreadystatechange = function(){

        if(xhr.readyState == 4 && xhr.status == 200){

            document.getElementById(
                "status"+id
            ).innerHTML = status;

        }

    }

    xhr.send(
        "status="+status+"&id="+id
    );

}

function deleteJob(id){

    if(confirm("Are you sure you want to delete this job?")){

        var xhr = new XMLHttpRequest();

        xhr.open(
            "POST",
            "http://localhost/job_portal/public/delete_job.php",
            true
        );

        xhr.setRequestHeader(
            "Content-type",
            "application/x-www-form-urlencoded"
        );

        xhr.onreadystatechange = function(){

            if(xhr.readyState == 4){

                if(xhr.status == 200){

                    document.getElementById(
                        "row"+id
                    ).remove();

                    alert(xhr.responseText);

                }else{

                    alert("Delete Failed");

                }

            }

        }

        xhr.send("id="+id);

    }

}