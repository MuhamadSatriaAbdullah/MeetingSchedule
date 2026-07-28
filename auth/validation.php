<?php 


function validations(mysqli $con, int $user_id){
    // =====================================
    // Ensure organization member
    // =====================================
    $stmt = mysqli_prepare($con,
        "SELECT id_member
        FROM organization_members
        WHERE id_user=? LIMIT 1");

    mysqli_stmt_bind_param($stmt,"i",$user_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if(mysqli_num_rows($result)==0){

        $default_organization_id = 1;

        $stmt = mysqli_prepare($con,
            "INSERT INTO organization_members
            (id_organization,id_user)
            VALUES (?,?)");

        mysqli_stmt_bind_param(
            $stmt,
            "ii",
            $default_organization_id,
            $user_id
        );

        mysqli_stmt_execute($stmt);
    }

    // =====================================
    // Ensure team member
    // =====================================
    $stmt = mysqli_prepare($con,
        "SELECT 1
        FROM team_members
        WHERE id_user=? LIMIT 1");

    mysqli_stmt_bind_param($stmt,"i",$user_id);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if(mysqli_num_rows($result)==0){

        $default_team_id = 2;

        $stmt = mysqli_prepare($con,
            "INSERT INTO team_members
            (id_team,id_user)
            VALUES (?,?)");

        mysqli_stmt_bind_param(
            $stmt,
            "ii",
            $default_team_id,
            $user_id
        );

        mysqli_stmt_execute($stmt);
    }

    // =====================================
    // Ensure Global Chat Member
    // =====================================

    $stmt = mysqli_prepare($con,"
        SELECT 1
        FROM chat_room_members
        WHERE id_room = ?
        AND id_user = ?
        LIMIT 1
    ");

    $global_room_id = 1; // <-- Your Global Chat room id

    mysqli_stmt_bind_param(
        $stmt,
        "ii",
        $global_room_id,
        $user_id
    );

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if(mysqli_num_rows($result) == 0){

        $stmt = mysqli_prepare($con,"
            INSERT INTO chat_room_members
            (id_room,id_user)
            VALUES (?,?)
        ");

        mysqli_stmt_bind_param(
            $stmt,
            "ii",
            $global_room_id,
            $user_id
        );

        mysqli_stmt_execute($stmt);
    }

    // =====================================
    // Create Welcome Task once
    // =====================================
    $stmt = mysqli_prepare($con,
        "SELECT id_task
        FROM tasks
        WHERE assigned_user_id=?
        AND title='Welcome'
        LIMIT 1");

    mysqli_stmt_bind_param($stmt,"i",$user_id);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if(mysqli_num_rows($result)==0){

        $stmt = mysqli_prepare($con,"
            INSERT INTO tasks
            (
                id_organization,
                assigned_type,
                assigned_user_id,
                title,
                short_desc,
                full_desc,
                project,
                status,
                progress,
                deadline,
                reward,
                penalty,
                is_overdue,
                is_finished,
                created_by
            )
            VALUES
            (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)
        ");

        $id_organization = 1;
        $assigned_type = "user";
        $title = "Welcome";
        $short_desc = "Get Comfortable";
        $full_desc = "Get Comfortable with your new environment";
        $project = "Introduction";
        $status = "to-do";
        $progress = 0;
        $deadline = "2030-01-01";
        $reward = 100;
        $penalty = 0;
        $is_overdue = 0;
        $is_finished = 0;
        $created_by = $user_id;

        mysqli_stmt_bind_param(
            $stmt,
            "isisssssisiiiis",
            $id_organization,
            $assigned_type,
            $user_id,
            $title,
            $short_desc,
            $full_desc,
            $project,
            $status,
            $progress,
            $deadline,
            $reward,
            $penalty,
            $is_overdue,
            $is_finished,
            $created_by
        );

        mysqli_stmt_execute($stmt);
    }
    
}

?>