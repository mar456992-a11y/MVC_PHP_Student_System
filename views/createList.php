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
    <div style="background-color: #37a0e1;" class=" py-2 px-2 rounded-top-2 ">
        <h3 class="text-white text-center"> Create Student List</h3>
    </div>

    <form action="index.php?action=store" method="POST"
          class="w-100 shadow-lg p-4 rounded-bottom-2"
          enctype="multipart/form-data">

        <div class="row">

        <!-- RIGHT : PROFILE -->
            <div class="col-md-4 text-center">
                
                <!-- FACEBOOK STYLE -->
                <label for="profile" class="profile-wrapper">

                    <img
                        id="preview"
                        src="https://i.pinimg.com/736x/3c/ae/07/3cae079ca0b9e55ec6bfc1b358c9b1e2.jpg"
                        class="rounded-circle object-fit-cover"
                        style="width:150px;height:150px;"
                        alt=""
                    >

                    <!-- CAMERA ICON -->
                    <span class="camera-icon">
                        <i class="bi bi-camera-fill"></i>
                    </span>

                </label>

                <label class="fs-5 pb-2 d-block">PROFILE</label>

                <!-- HIDDEN INPUT -->
                <input
                    type="file"
                    name="profile"
                    id="profile"
                    class="d-none"
                    onchange="previewImage(this,'preview')"
                >
            </div>

            <!-- LEFT -->
            <div class="col-md-8">
                <div>
                    <label class="fs-5 pb-2">name</label>
                    <input placeholder="enter name of student" type="text" name="name" class="form-control">
                </div>

                <div class="mt-3">
                    <label class="fs-5 pb-2">gender</label>
                    <input placeholder="enter gender of student" type="text" name="gender" class="form-control">
                </div>

                <div class="mt-3">
                    <label class="fs-5 pb-2">score</label>
                    <input placeholder="enter score of student" type="text" name="score" class="form-control">
                </div>

                <div class="mt-3">
                    <label class="fs-5 pb-2">grade</label>
                    <input placeholder="enter grade of student" type="text" name="grade" class="form-control">
                </div>
            </div>


        </div>

        <div class="mt-4 d-flex justify-content-end gap-2">
            <button type="submit"  style="background-color: #37a0e1; border: none;" class="btn text-white">Uploads</button>
            <a href="index.php?action=list"
               class="bg-danger text-decoration-none px-3 rounded-2 py-2 text-white">
               Cancel
            </a>
        </div>

    </form>
</div>

<?php
    include 'footer.php';
?>
