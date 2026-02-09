<?php include 'header.php'; ?>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="text-secondary fw-bold text-center flex-grow-1">Student Management System</h3>
        <a href="index.php?action=create" class="btn btn-success px-4 py-2 rounded">+ Add</a>
    </div>

    <div class="table-responsive shadow-sm rounded">
        <table class="table  table-hover align-middle mb-0">
            <thead class="table-primary text-center">
                <tr>
                    <th>ID</th>
                    <th>Profile</th>
                    <th>Name</th>
                    <th>Gender</th>
                    <th>Score</th>
                    <th>Grade</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while($rows = mysqli_fetch_assoc($students)) : ?>
                <tr class="text-center">
                    <td><?= $rows['id'] ?></td>
                    <td>
                        <img src="uploads/<?= $rows['profile'] ?>" alt="Profile" 
                             class="rounded-circle border border-secondary" 
                             style="width: 50px; height: 50px; object-fit: cover;">
                    </td>
                    <td><?= $rows['name'] ?></td>
                    <td><?= $rows['gender'] ?></td>
                    <td><?= $rows['score'] ?></td>
                    <td><?= $rows['grade'] ?></td>
                    <td class="text-center">
                        <div class="d-flex justify-content-center gap-2">
                            <a href="index.php?action=getone&id=<?= $rows['id'] ?>" style="background-color: #37a0e1; border:none;"
                            class="btn btn-sm btn-primary py-1">Edit</a>
                            <a href="index.php?action=delete&id=<?= $rows['id'] ?>" 
                            class="btn btn-sm btn-danger py-1"
                            onclick="return confirm('Are you sure you want to delete this student?');">
                            Remove
                            </a>
                        </div>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'footer.php'; ?>
