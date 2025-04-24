<?php   include '../header.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Organization-Wide Skill Comparison</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../style.css"> <!-- Custom CSS -->
    <style>
        /* Body and Container Styling */
        body {
            background-color: #f8f9fa;
            /* Light background for the page */
        }

        .container {
            margin-top: 30px;
            /* Space above the container */
        }

        /* Card Styling */
        .card {
            border-radius: 15px;
            /* Rounded corners */
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            /* Soft shadow */
        }

        .card-header {
            background-color: #007bff;
            /* Bootstrap primary color */
            color: white;
            /* White text for header */
            border-top-left-radius: 15px;
            border-top-right-radius: 15px;
        }

        /* Table Header and Link Styling */
        .table th {
            background-color: #007bff;
            /* Primary color for table header */
            color: white;
            /* White text for table header */
            cursor: pointer;
            /* Pointer for sortable columns */
            text-align: left;
            /* Left-align text */
        }

        .table th a,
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

        .active-toggle {
            cursor: pointer;
            /* Pointer for checkbox */
        }

        .btn-sm {
            padding: 0.2rem 0.5rem;
            /* Adjust button padding */
        }

        /* IBox Styling */
        .ibox {
            border: 1px solid #e7eaec;
            border-radius: 5px;
            margin-bottom: 20px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .ibox-title {
            background-color: #007bff;
            /* Primary color */
            color: #ffffff;
            padding: 10px;
            border-radius: 5px 5px 0 0;
        }

        /* Spinner and Rating Definition Styling */
        .spinner {
            display: none;
            /* Hidden by default; shown during loading */
            justify-content: center;
            align-items: center;
            height: 100px;
        }

        .RatingDefinition {
            margin-top: 20px;
        }
        .canvas{
            box-shadow: aqua 1px 1px 1px 1px ;
        }
    </style>
</head>
<body>
    <div class="container my-5">

    <h1>Organization-Wide Skill Comparison</h1>
    
<!-- breadcrumb -->
    <nav style="--bs-breadcrumb-divider: url(&#34;data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='8' height='8'%3E%3Cpath d='M2.5 0L1 1.5 3.5 4 1 6.5 2.5 8l4-4-4-4z' fill='%236c757d'/%3E%3C/svg%3E&#34;);"
            aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="../dashboard.php">
                        <i class="fas fa-home"></i> Home
                    </a>
                </li>
                <li class="breadcrumb-item">
                    <a href="#">
                        <i class="fas fa-chart-line"></i> Skill Gap Reports
                    </a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">
                    <i class="fas fa-users"></i> Employees Comparison (Entire Organization)
                </li>
            </ol>
        </nav>

<!-- breadcrumb end -->

         <div class="wrapper wrapper-content">
       <div class="row">
                <div class="col-lg-12">
                    <div class="ibox float-e-margins">
                        <div class="ibox-title">
                            <h5>Compare employees vis-a-vis a skill across organization</h5>
                        </div>
                        <div class="ibox-content p-2">
                        <div class="row">
                                <div class="col-sm-12">
                                  <div class="form-group">
                                                <label for="skillSelect">Select Skill:</label>
                                            <select id="skillSelect"  class="form-control" onchange="fetchAndRenderOrgChart()">
                                            <!-- Skills will be loaded dynamically -->
                                             <option value="">select skills</option>
                                            </select>
                                    </div>
                                          <div id="display"></div>
                                    </div>
                   
                     </div>
                     <!-- row -->
                </div>
                <!-- ibox-content -->
                  </div>
                  <!-- ibox -->
            </div>
<!-- 12 -->
           
        </div>

            
        </div>

      <div class="canvas">
    <canvas id="orgSkillChart" width="600" height="400"></canvas>
    </div>
    </div>
       

         
   
    <script>
        async function fetchSkills() {
            try {
                const response = await fetch('get_skills.php');
                const skills = await response.json();

                const skillSelect = document.getElementById('skillSelect');

                // Clear and populate the select dropdown
                skillSelect.innerHTML = "<option value=''  selected>-Select Skills-</option>";
                skills.forEach(skill => {
                    const option = document.createElement('option');
                    option.value = skill.skill_name;
                    option.textContent = skill.skill_name;
                    skillSelect.appendChild(option);
                });

                // Load the initial chart with the first skill in the list
                if (skills.length > 0) {
                    fetchAndRenderOrgChart(skills[0].skill_name);
                }
            } catch (error) {
                console.error("Error fetching skills:", error);
                
            }
        }

        let chartInstance = null; // Global variable to store the chart instance

async function fetchAndRenderOrgChart(skillName = null) {
    const skillSelect = document.getElementById('skillSelect');
    const selectedSkill = skillName || skillSelect.value;

    try {
        const response = await fetch(`organization_comparison.php?skill_name=${encodeURIComponent(selectedSkill)}`);
        const data = await response.json();

        // Group data by business unit
        const businessUnits = [...new Set(data.map(item => item.business_unit_name))];
        const chartData = businessUnits.map(unit => {
            const unitData = data.filter(item => item.business_unit_name === unit);
            return {
                businessUnit: unit,
                employees: unitData.map(item => `${item.first_name} ${item.last_name}`),
                proficiencyValues: unitData.map(item => item.proficiency_value)
            };
        });

        const ctx = document.getElementById('orgSkillChart').getContext('2d');

        // Destroy the previous chart instance if it exists
        if (chartInstance) {
            chartInstance.destroy();
        }

        // Render the chart for the first business unit as an example
        chartInstance = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: chartData[0].employees,
                datasets: [{
                    label: `Proficiency Levels for ${chartData[0].businessUnit}`,
                    data: chartData[0].proficiencyValues,
                    backgroundColor: 'rgba(75, 192, 192, 0.2)',
                    borderColor: 'rgba(75, 192, 192, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: true,
                        position: 'top'
                    }
                },
                scales: {
                    y: {
                        min: 0,
                        max: 4,
                        title: {
                            display: true,
                            text: 'Proficiency Level (1-4)'
                        }
                    },
                    x: {
                        title: {
                            display: true,
                            text: 'Employee'
                        }
                    }
                }
            }
        });
        if(selectedSkill){
            if(!chartInstance )
            {
                document.getElementById("display").innerHtml = "No data found for the selected skill";
            }
        }
        
    } catch (error) {
        console.error('Error fetching or rendering chart data:', error);
        // alert("No data found for the selected skill");
    }
}

        // Load the chart and skills on page load
        window.onload = fetchSkills;
    </script>

<?php   include '../footer.php'; ?>

</body>
</html>
