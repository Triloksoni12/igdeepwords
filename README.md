# ForecastHR

Welcome to the ForecastHR Project! This project is designed to manage and display user profiles, including personal details, work history, qualifications, certifications, skills, and recommendations. It leverages PHP and MySQL for backend operations and Bootstrap for a responsive frontend design.

## Table of Contents

- [Project Overview](#project-overview)
- [Features](#features)
- [Getting Started](#getting-started)
- [Project Structure](#project-structure)
- [Contributing](#contributing)
- [License](#license)

## Project Overview

ForecastHR is a comprehensive solution for managing employee profiles within an organization. It provides a user-friendly interface for viewing and editing personal information, work history, qualifications, and more.

## Features

- **Profile Management**: View and edit personal details, including job title, department, and contact information.
- **Work History**: Display past and current job roles with details like company name and duration.
- **Qualifications and Certifications**: List educational qualifications and professional certifications.
- **Skills**: Showcase skills with self and manager ratings.
- **Recommendations**: Manage and view recommendations from peers and managers.

## Getting Started

To get started with the project, follow these steps:

1. **Clone the Repository**:
   ```bash
   git clone https://github.com/yourusername/forecasthr.git
   cd forecasthr
   ```

2. **Install Dependencies**:
   Use Composer to install the necessary PHP libraries:
   ```bash
   composer install
   ```

3. **Set Up the Database**:
   - Create a MySQL database and import the provided SQL file to set up the necessary tables.
   - Update the `db.php` file with your database credentials.

4. **Run the Project**:
   - Use a local server like XAMPP or WAMP to host the project.
   - Access the project in your browser at `http://localhost/forecasthr`.

## Project Structure

- **`employeeManagement`**: Manage employee details, roles, and skills.
- **`employeeSkillReport`**: Generate reports on employee skills.
- **`imports`**: Import data like skills and departments.
- **`myWorkOpportunities`**: Manage work opportunities.
- **`rateProficiency`**: Rate and save proficiency levels.
- **`skillsManagement`**: Manage skills.
- **`uploads`**: Store uploaded files.
- **`vendor`**: Contains all the project's dependencies.

## License

This project is licensed under the MIT License. See the [LICENSE](LICENSE) file for more details.
