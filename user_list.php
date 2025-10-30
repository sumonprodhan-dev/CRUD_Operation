<?php include('config.php'); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="css/user_list.css">
</head>

<body>
    <div class="header">
        <?php include('header.php'); ?>
    </div>


    <div class="userTable">
        <div class="container">
            <div class="row">
                <h2>User List</h2>
                <div class="col-md-12">
                    <table>
                        <thead>
                            <tr>
                                <th>Image</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><img src="https://i.pravatar.cc/80?img=5" alt="user"></td>
                                <td>Md. Sumon Prodhan</td>
                                <td>sumon@example.com</td>
                                <td>Active</td>
                                <td>
                                    <button class="preview-btn" onclick="previewImage('https://i.pravatar.cc/300?img=5')">Preview</button>
                                    <button class="update-btn">Update</button>
                                    <button class="delete-btn">Delete</button>
                                </td>
                            </tr>
                            <tr>
                                <td><img src="https://i.pravatar.cc/80?img=9" alt="user"></td>
                                <td>Rafsan Rahman</td>
                                <td>rafsan@example.com</td>
                                <td>Inactive</td>
                                <td>
                                    <button class="preview-btn" onclick="previewImage('https://i.pravatar.cc/300?img=9')">Preview</button>
                                    <button class="update-btn">Update</button>
                                    <button class="delete-btn">Delete</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>

                    <!-- Popup Modal -->
                    <div class="modal" id="imageModal">
                        <div class="modal-content">
                            <span class="close" onclick="closeModal()">&times;</span>
                            <img id="previewImg" src="" alt="Preview">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <script>
        const modal = document.getElementById('imageModal');
        const previewImg = document.getElementById('previewImg');

        function previewImage(src) {
            previewImg.src = src;
            modal.style.display = 'flex';
        }

        function closeModal() {
            modal.style.display = 'none';
        }

        // Close when clicking outside the image
        window.onclick = function(event) {
            if (event.target === modal) {
                modal.style.display = 'none';
            }
        }
    </script>

</body>

</html>