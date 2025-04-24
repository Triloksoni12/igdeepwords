<?php
// Include your database connection file
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Add Skills</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css"> <!-- Custom CSS -->
    <style>
        body {
            background-color: #f8f9fa;
            /* Light background for the page */
        }

        .container {
            margin-top: 30px;
            /* Add space above the container */
        }

        .card {
            border-radius: 15px;
            /* Rounded corners for the card */
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            /* Soft shadow */
        }

        .card-header {
            background-color: #007bff;
            /* Bootstrap primary color */
            color: white;
            /* White text for header */
            border-top-left-radius: 15px;
            /* Rounded corners */
            border-top-right-radius: 15px;
            /* Rounded corners */
        }

        .table th a {
            color: white;
            /* Set link color to white */
        }

        .header-link {
            color: white;
            /* Set link color to white */
            text-decoration: none;
            /* Remove underline */
        }

        .header-link:hover {
            text-decoration: underline;
            /* Optional: underline on hover */
        }




        .table tr th {
            background-color: #007bff;
            /* Bootstrap primary color for table header */
            color: white;
            /* White text for table header */
            cursor: pointer;
            /* Indicate sortable columns */

            /* Maintain consistent padding */
            text-align: left;
            /* Align text to the left */
        }




        .active-toggle {
            cursor: pointer;
            /* Pointer for checkbox */
        }

        .btn-sm {
            padding: 0.2rem 0.5rem;
            /* Adjust button padding */
        }
    </style>
</head>

<body>

    <div class="container my-5">


        <div class="card-body">
            <div class="card mt-4">
                <div class="card-header">skills</div>

                <form method="POST" action="editProfileskill.php">
                    <?php foreach ($categories as $category): ?>
                        <div class="card mb-3">
                            <div class="card-header  text-white">
                                <?= htmlspecialchars($category['category_name']); ?>
                            </div>
                            <div class="card-body">
                                <div class="skills-container mt-3" data-category-id="<?= htmlspecialchars($category['category_id']); ?>">
                                    <?php if (isset($existing_skills[$category['category_id']])): ?>
                                        <?php foreach ($existing_skills[$category['category_id']] as $existing_skill): ?>
                                            <div class="row align-items-center mb-3">
                                                <input type="hidden" name="category_id[]" value="<?= htmlspecialchars($category['category_id']); ?>">
                                                <div class="col-md-5">
                                                    <label class="form-label">Skill Name</label>
                                                    <select class="form-select" name="skill_name[]" required>
                                                        <?php foreach ($skills as $skill): ?>
                                                            <option value="<?= htmlspecialchars($skill['skill_name']); ?>" <?= $existing_skill['skill_name'] == $skill['skill_name'] ? "selected" : ""; ?>>
                                                                <?= htmlspecialchars($skill['skill_name']); ?>
                                                            </option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label">Rating</label>
                                                    <select class="form-select" name="self_rating[]" required>
                                                        <option value="0 - No Experience" <?= $existing_skill['self_rating'] == "0 - No Experience" ? "selected" : ""; ?>>0 - No Experience</option>
                                                        <option value="1 - Background" <?= $existing_skill['self_rating'] == "1 - Background" ? "selected" : ""; ?>>1 - Background</option>
                                                        <option value="2 - Beginner" <?= $existing_skill['self_rating'] == "2 - Beginner" ? "selected" : ""; ?>>2 - Beginner</option>
                                                        <option value="3 - Advanced" <?= $existing_skill['self_rating'] == "3 - Advanced" ? "selected" : ""; ?>>3 - Advanced</option>
                                                        <option value="4 - Expert" <?= $existing_skill['self_rating'] == "4 - Expert" ? "selected" : ""; ?>>4 - Expert</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-2">
                                                <a href='delete_skill.php?deleteSkill=true&category_id=<?= htmlspecialchars($category['category_id']) ?>&skill_name=<?= htmlspecialchars($existing_skill['skill_name']) ?>' class="btn btn-danger btn-sm mt-4">Delete</a>

                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </div>
                                <button type="button" class="btn btn-secondary add-skill-btn" data-category-id="<?= htmlspecialchars($category['category_id']); ?>">Add Skill</button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    <div class="card-body">
                    <button type="submit" name="saveSkills" class="btn btn-primary">Save</button>
                    </div>
                   
                </form>
            </div>
        </div>

    </div>
    
    

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        const skills = <?= json_encode($skills); ?>;
        document.querySelectorAll('.add-skill-btn').forEach(button => {
            button.addEventListener('click', function() {
                const categoryId = this.getAttribute('data-category-id');
                const container = this.closest('.card').querySelector('.skills-container');
                const skillRow = document.createElement('div');
                skillRow.classList.add('row', 'align-items-center', 'mb-3');
                skillRow.innerHTML = `
                <input type="hidden" name="category_id[]" value="${categoryId}">
                <div class="col-md-5">
                    <label class="form-label">Skill Name</label>
                    <select class="form-select" name="skill_name[]" required>
                        ${skills.map(skill => `<option value="${skill.skill_name}">${skill.skill_name}</option>`).join('')}
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Rating</label>
                    <select class="form-select" name="self_rating[]" required>
                        <option value="0 - No Experience">0 - No Experience</option>
                        <option value="1 - Background">1 - Background</option>
                        <option value="2 - Beginner">2 - Beginner</option>
                        <option value="3 - Advanced">3 - Advanced</option>
                        <option value="4 - Expert">4 - Expert</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="button" class="btn btn-danger btn-sm remove-skill-btn mt-4">Remove</button>
                </div>
            `;
                container.appendChild(skillRow);
                skillRow.querySelector('.remove-skill-btn').addEventListener('click', function() {
                    skillRow.remove();
                });
            });
        });
    </script>

</body>

</html>