<?php
    include 'header.php';
?>
<style>
    .profile-wrapper {
        position: relative;
        display: inline-block;
    }
    .camera-icon {
        position: absolute;
        bottom: 8px;
        right: 8px;
        width: 36px;
        height: 36px;
        background: rgba(0,0,0,0.6);
        border-radius: 50%;
        color: #fff;
        font-size: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
    }
</style>

<div style="width: 800px;" class="mx-auto p-3">
    <div style="background-color: #60b7ed;" class="py-2 px-2 rounded-top-2">
       <h3 class="text-white text-center">Update Student</h3>
    </div>

    <form action="index.php?action=update" method="POST" class="w-100 shadow-lg p-4 rounded-bottom-2" enctype="multipart/form-data">

        <input type="hidden" value="<?= $student['id'] ?>" name="id" class="form-control">

        <div class="row">

        <!-- RIGHT : Profile -->
            <div class="col-md-4 text-center">
                

                <label for="profile" class="profile-wrapper">
                    <img
                        id="preview"
                        src="uploads/<?= $student['profile'] ?>"
                        class="rounded-circle object-fit-cover"
                        style="width:150px;height:150px;cursor:pointer;"
                        alt=""
                    >
                    <span class="camera-icon">
                        <i class="bi bi-camera-fill"></i>
                    </span>
                </label>
                <label class="fs-5 pb-2 d-block">PROFILE</label>

                <input
                    type="file"
                    name="profile"
                    id="profile"
                    class="d-none"
                    onchange="previewImage(this,'preview')"
                >

            </div>

            <!-- LEFT : Form fields -->
            <div class="col-md-8">

                <div>
                    <label class="fs-5 pb-2">Name</label>
                    <input placeholder="enter name of student" value="<?= $student['name'] ?>" type="text" name="name" class="form-control">
                </div>

                <div class="mt-3">
                    <label class="fs-5 pb-2">GENDER</label>
                    <input placeholder="enter gender of student" value="<?= $student['gender'] ?>" type="text" name="gender" class="form-control">
                </div>

                <div class="mt-3">
                    <label class="fs-5 pb-2">SCORE</label>
                    <input placeholder="enter score of student" value="<?= $student['score'] ?>" type="text" name="score" class="form-control">
                </div>

                <div class="mt-3">
                    <label class="fs-5 pb-2">GRADE</label>
                    <input placeholder="enter grade of student" value="<?= $student['grade'] ?>" type="text" name="grade" class="form-control">
                </div>

            </div>

            

        </div>

        <div class="mt-4 d-flex justify-content-end gap-2">
            <button type="submit" style="background-color: #37a0e1; border:none;" class="btn text-white">Update</button>
            <a href="index.php?action=list" style="background-color: red;" class="text-decoration-none px-3 rounded-2 py-2 text-white">Cancel</a>
        </div>

    </form>
</div>

<?php
    include 'footer.php';
?>
