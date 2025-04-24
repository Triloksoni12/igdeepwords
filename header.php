<?php
session_start();
include('db.php');
$current_page = basename($_SERVER['PHP_SELF']);

function renderMenuItem($item, $parentPath = '', $level = 0)
{
    $path = $parentPath ? "$parentPath/{$item['label']}" : $item['label'];
    $hasSubmenu = isset($item['submenu']) && !empty($item['submenu']);
    $hasLink = isset($item['link']);
    $indent = $level * 4;

    $html = "<div class='menu-item' data-path='" . htmlspecialchars($path) . "'>";

    if ($hasLink) {
        $html .= "<a href='{$item['link']}'";
    } else {
        $html .= "<button type='button'";
    }

    $html .= " class='w-full flex items-center px-4 py-2 text-sm font-medium text-gray-300 hover:bg-gray-700 hover:text-white transition-all duration-200 focus:outline-none " . ($hasSubmenu ? 'dropdown-btn' : '') . "' style='padding-left: " . ($indent + 16) . "px' " . ($hasSubmenu ? "onclick='toggleSubMenu(this)'" : "") . ">";

    $html .= "<svg class='flex-shrink-0 h-5 w-5 mr-3 text-gray-400 group-hover:text-white' xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24'><path d='{$item['icon']}' /></svg>";
    $html .= "<span class='flex-1 whitespace-nowrap'>{$item['label']}</span>";

    if ($hasSubmenu) {
        $html .= "<svg class='ml-auto h-4 w-4 text-gray-400 group-hover:text-white transition-transform duration-200 submenu-icon' xmlns='http://www.w3.org/2000/svg' viewBox='0 -960 960 960'><path d='M480-361q-8 0-15-2.5t-13-8.5L268-556q-11-11-11-28t11-28q11-11 28-11t28 11l156 156 156-156q11-11 28-11t28 11q11 11 11 28t-11 28L508-372q-6 6-13 8.5t-15 2.5Z' /></svg>";
    }

    $html .= $hasLink ? "</a>" : "</button>";

    if ($hasSubmenu) {
        $html .= "<div class='submenu overflow-hidden transition-all duration-300' style='max-height: 0;'>";
        foreach ($item['submenu'] as $subItem) {
            $html .= renderMenuItem($subItem, $path, $level + 1);
        }
        $html .= "</div>";
    }

    $html .= "</div>";
    return $html;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FORECASTHR</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --base-clr: #11121a;
            --line-clr: #42434a;
            --hover-clr: #222533;
            --text-clr: #e6e6ef;
            --accent-clr: #5e63ff;
            --secondary-text-clr: #b0b3c1;
        }

        body {
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            display: grid;
            grid-template-rows: auto 1fr;
            grid-template-columns: auto 1fr;
            color: var(--text-clr);
            background-color: #f8f9fa;
        }

        #header {
            grid-column: 1 / -1;
            background-color: var(--base-clr);
            border-bottom: 1px solid var(--line-clr);
            padding: 1rem 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        #sidebar {
            grid-row: 2;
            height: calc(100vh - 64px);
            width: 300px;
            padding: 0.5rem 1rem;
            background-color: var(--base-clr);
            border-right: 1px solid var(--line-clr);
            position: sticky;
            top: 64px;
            /* transition: width 0.3s ease-in-out; */
            overflow-x: hidden;
            overflow-y: auto;
        }

        #sidebar.close {
            width: 70px;
            padding: 0.5rem;
        }

        #sidebar.close span,
        #sidebar.close .submenu,
        #sidebar.close .submenu-icon {
            display: none;
        }

        #sidebar ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        #sidebar .logo {
            font-weight: 600;
        }

        #sidebar a, #sidebar .dropdown-btn {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 0.85rem;
            border-radius: 0.5rem;
            text-decoration: none;
            color: var(--text-clr);
            /* transition: background-color 0.2s; */
        }

        #sidebar a:hover, #sidebar .dropdown-btn:hover {
            background-color: var(--hover-clr);
        }

        #sidebar .active a {
            color: var(--accent-clr);
        }

        #sidebar .active a svg {
            fill: var(--accent-clr);
        }

        #sidebar .sub-menu {
            display: block;
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease-in-out;
        }

        #sidebar .sub-menu.show {
            max-height: 1000px;
        }

        #sidebar .sub-menu a {
            padding-left: 2rem;
        }

        #toggle-btn {
            margin-left: auto;
            padding: 1rem;
            border: none;
            border-radius: 0.5rem;
            background: none;
            cursor: pointer;
        }

        #toggle-btn:hover {
            background-color: var(--hover-clr);
        }

        #toggle-btn svg {
            transition: transform 0.15s ease;
        }

        #toggle-btn.rotate svg {
            transform: rotate(180deg);
        }

        .dropdown-btn.rotate .submenu-icon {
            transform: rotate(180deg);
        }

        /* main {
            grid-row: 2;
            grid-column: 2;
            padding: min(30px, 7%);
        } */

        .search-container {
            position: relative;
            width: 300px;
        }

        .search-container input {
            width: 100%;
            padding: 0.5rem 2.5rem 0.5rem 1rem;
            border-radius: 0.5rem;
            border: 1px solid var(--line-clr);
            background-color: var(--hover-clr);
            color: var(--text-clr);
        }

        .search-container input:focus {
            outline: none;
            border-color: var(--accent-clr);
        }

        .search-container svg {
            position: absolute;
            right: 0.75rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--secondary-text-clr);
        }

        .profile-menu {
            position: relative;
        }

        .profile-button {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
            background-color: var(--hover-clr);
            color: var(--text-clr);
            cursor: pointer;
        }

        .profile-dropdown {
            position: absolute;
            right: 0;
            top: 100%;
            margin-top: 0.5rem;
            background-color: var(--base-clr);
            border: 1px solid var(--line-clr);
            border-radius: 0.5rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            min-width: 150px;
            display: none;
            z-index: 1000;
        }

        .profile-dropdown.show {
            display: block;
        }

        .profile-dropdown a {
            display: block;
            padding: 0.75rem 1rem;
            color: var(--text-clr);
            text-decoration: none;
            transition: background-color 0.2s;
        }

        .profile-dropdown a:hover {
            background-color: var(--hover-clr);
        }

        @media (max-width: 800px) {
            body {
                grid-template-columns: 1fr;
                grid-template-rows: auto 1fr;
            }

            #header {
                padding: 1rem;
            }

            .search-container {
                width: 200px;
            }

            /* main {
                padding: 2rem 1rem 60px 1rem;
                grid-column: 1;
            } */

            #sidebar {
                grid-row: 3;
                height: 60px;
                width: 100%;
                border-right: none;
                border-top: 1px solid var(--line-clr);
                position: fixed;
                top: unset;
                bottom: 0;
                padding: 0;
                z-index: 100;
            }

            #sidebar ul {
                display: grid;
                grid-auto-columns: 60px;
                grid-auto-flow: column;
                align-items: center;
                overflow-x: auto;
            }

            #sidebar a, #sidebar .dropdown-btn {
                width: 60px;
                height: 60px;
                padding: 0;
                border-radius: 0;
                justify-content: center;
            }

            #sidebar ul li span, #sidebar ul li:first-child, .dropdown-btn .submenu-icon {
                display: none;
            }

            #sidebar .sub-menu {
                display: none;
            }

            #sidebar .sub-menu.show {
                display: flex;
                position: fixed;
                bottom: 60px;
                left: 0;
                height: 60px;
                width: 100%;
                background-color: var(--hover-clr);
                border-top: 1px solid var(--line-clr);
                max-height: none;
                overflow-x: auto;
                justify-content: center;
            }

            #sidebar .sub-menu.show > div {
                display: flex;
                overflow-x: auto;
            }

            #sidebar .sub-menu.show li {
                display: inline-flex;
            }

            #sidebar .sub-menu.show a {
                padding: 1rem;
                width: auto;
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <header id="header">
        <div class="flex items-center gap-4">
            <h1 class="text-xl font-semibold ">  <a  href="../dashboard.php">
                    <bolld>F</bolld><small>ORECAST</small><bolld>HR</bolld>
                </a></h1>
        </div>
        <div class="flex items-center gap-4">
            <div class="search-container">
                <input type="text" placeholder="Search..." class="focus:ring-0">
                <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M9.5,3A6.5,6.5 0 0,1 16,9.5C16,11.11 15.41,12.59 14.44,13.73L14.71,14H15.5L20.5,19L19,20.5L14,15.5V14.71L13.73,14.44C12.59,15.41 11.11,16 9.5,16A6.5,6.5 0 0,1 3,9.5A6.5,6.5 0 0,1 9.5,3M9.5,5C7,5 5,7 5,9.5C5,12 7,14 9.5,14C12,14 14,12 14,9.5C14,7 12,5 9.5,5Z" />
                </svg>
            </div>
            <div class="profile-menu">
                <button class="profile-button" onclick="toggleProfileMenu()">
                    <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12,4A4,4 0 0,1 16,8A4,4 0 0,1 12,12A4,4 0 0,1 8,8A4,4 0 0,1 12,4M12,14C16.42,14 20,15.79 20,18V20H4V18C4,15.79 7.58,14 12,14Z" />
                    </svg>
                    <span><?php echo isset($_SESSION['username']) ? $_SESSION['username'] : ' '; ?></span>
                </button>
                <div class="profile-dropdown">
                    <a href="../my-profile.php">My Profile</a>
                    <a href="../logout.php">Logout</a>
                </div>
            </div>
        </div>
    </header>
    <nav id="sidebar">
  <ul>
    <li class="flex justify-end mb-4">
      <span class="logo"></span>
      <button onclick="toggleSidebar()" id="toggle-btn" class="p-4 rounded-lg hover:bg-gray-700">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 -960 960 960" fill="currentColor">
          <path d="m313-480 155 156q11 11 11.5 27.5T468-268q-11 11-28 11t-28-11L228-452q-6-6-8.5-13t-2.5-15q0-8 2.5-15t8.5-13l184-184q11-11 27.5-11.5T468-692q11 11 11 28t-11 28L313-480Zm264 0 155 156q11 11 11.5 27.5T732-268q-11 11-28 11t-28-11L492-452q-6-6-8.5-13t-2.5-15q0-8 2.5-15t8.5-13l184-184q11-11 27.5-11.5T732-692q11 11 11 28t-11 28L577-480Z"/>
        </svg>
      </button>
    </li>
    <li class="<?php echo ($current_page == 'dashboard.php') ? 'active' : ''; ?>">
      <a href="../dashboard.php" class="flex items-center gap-4 p-3 rounded-lg hover:bg-gray-700">
        <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
          <path d="M13,3V9H21V3M13,21H21V11H13M3,21H11V15H3M3,13H11V3H3V13Z" />
        </svg>
        <span>Talent Dashboard</span>
      </a>
    </li>
    <li>
      <button onclick="toggleSubMenu(this)" class="dropdown-btn flex items-center gap-4 p-3 rounded-lg hover:bg-gray-700 w-full text-left">
        <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
          <path d="M14,12L10,8V11H2V13H10V16M20,18V6C20,4.89 19.1,4 18,4H6A2,2 0 0,0 4,6V9H6V6H18V18H6V15H4V18A2,2 0 0,0 6,20H18A2,2 0 0,0 20,18Z" />
        </svg>
        <span>Imports</span>
        <svg class="ml-auto h-4 w-4 submenu-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 -960 960 960" fill="currentColor">
          <path d="M480-361q-8 0-15-2.5t-13-8.5L268-556q-11-11-11-28t11-28q11-11 28-11t28 11l156 156 156-156q11-11 28-11t28 11q11 11 11 28t-11 28L508-372q-6 6-13 8.5t-15 2.5Z"/>
        </svg>
      </button>
      <ul class="sub-menu">
        <div>
          <li class="<?php echo ($current_page == '../imports/departmentMaster.php') ? 'active' : ''; ?>">
            <a href="../imports/departmentMaster.php" class="block p-3 pl-8 rounded-lg hover:bg-gray-700">Department Master</a>
          </li>
          <li class="<?php echo ($current_page == '../imports/locationMaster.php') ? 'active' : ''; ?>">
            <a href="../imports/locationMaster.php" class="block p-3 pl-8 rounded-lg hover:bg-gray-700">Location Master</a>
          </li>
          <li class="<?php echo ($current_page == '../imports/SkillsMaster.php') ? 'active' : ''; ?>">
            <a href="../imports/SkillsMaster.php" class="block p-3 pl-8 rounded-lg hover:bg-gray-700">Skill Master</a>
          </li>
        </div>
      </ul>
    </li>
    <li>
      <button onclick="toggleSubMenu(this)" class="dropdown-btn flex items-center gap-4 p-3 rounded-lg hover:bg-gray-700 w-full text-left">
        <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
          <path d="M3 5V19H20V5H3M7 7V9H5V7H7M5 13V11H7V13H5M5 15H7V17H5V15M18 17H9V15H18V17M18 13H9V11H18V13M18 9H9V7H18V9Z" />
        </svg>
        <span>Employee Management</span>
        <svg class="ml-auto h-4 w-4 submenu-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 -960 960 960" fill="currentColor">
          <path d="M480-361q-8 0-15-2.5t-13-8.5L268-556q-11-11-11-28t11-28q11-11 28-11t28 11l156 156 156-156q11-11 28-11t28 11q11 11 11 28t-11 28L508-372q-6 6-13 8.5t-15 2.5Z"/>
        </svg>
      </button>
      <ul class="sub-menu">
        <div>
          <li class="<?php echo ($current_page == '../employeeManagement/manageEmployees.php') ? 'active' : ''; ?>">
            <a href="../employeeManagement/manageEmployees.php" class="block p-3 pl-8 rounded-lg hover:bg-gray-700">Manage Employees</a>
          </li>
          <li class="<?php echo ($current_page == '../employeeManagement/manageRole.php') ? 'active' : ''; ?>">
            <a href="../employeeManagement/manageRole.php" class="block p-3 pl-8 rounded-lg hover:bg-gray-700">Manage Employee Roles</a>
          </li>
        </div>
      </ul>
    </li>
    <li>
      <button onclick="toggleSubMenu(this)" class="dropdown-btn flex items-center gap-4 p-3 rounded-lg hover:bg-gray-700 w-full text-left">
        <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
          <path d="M3 5V19H20V5H3M7 7V9H5V7H7M5 13V11H7V13H5M5 15H7V17H5V15M18 17H9V15H18V17M18 13H9V11H18V13M18 9H9V7H18V9Z" />
        </svg>
        <span>Skills Management</span>
        <svg class="ml-auto h-4 w-4 submenu-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 -960 960 960" fill="currentColor">
          <path d="M480-361q-8 0-15-2.5t-13-8.5L268-556q-11-11-11-28t11-28q11-11 28-11t28 11l156 156 156-156q11-11 28-11t28 11q11 11 11 28t-11 28L508-372q-6 6-13 8.5t-15 2.5Z"/>
        </svg>
      </button>
      <ul class="sub-menu">
        <div>
          <li class="<?php echo ($current_page == '../skillsManagement/skillsCategory.php') ? 'active' : ''; ?>">
            <a href="../skillsManagement/skillsCategory.php" class="block p-3 pl-8 rounded-lg hover:bg-gray-700">Skills Category</a>
          </li>
          <li class="<?php echo ($current_page == '../skillsManagement/skills.php') ? 'active' : ''; ?>">
            <a href="../skillsManagement/skills.php" class="block p-3 pl-8 rounded-lg hover:bg-gray-700">Skills</a>
          </li>
        </div>
      </ul>
    </li>
    <li>
      <button onclick="toggleSubMenu(this)" class="dropdown-btn flex items-center gap-4 p-3 rounded-lg hover:bg-gray-700 w-full text-left">
        <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
          <path d="M20,6C20.58,6 21.05,6.2 21.42,6.59C21.8,7 22,7.45 22,8V19C22,19.55 21.8,20 21.42,20.41C21.05,20.8 20.58,21 20,21H4C3.42,21 2.95,20.8 2.58,20.41C2.2,20 2,19.55 2,19V8C2,7.45 2.2,7 2.58,6.59C2.95,6.2 3.42,6 4,6H8V4C8,3.42 8.2,2.95 8.58,2.58C8.95,2.2 9.42,2 10,2H14C14.58,2 15.05,2.2 15.42,2.58C15.8,2.95 16,3.42 16,4V6H20M4,8V19H20V8H4M14,6V4H10V6H14Z" />
        </svg>
        <span>Opportunities</span>
        <svg class="ml-auto h-4 w-4 submenu-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 -960 960 960" fill="currentColor">
          <path d="M480-361q-8 0-15-2.5t-13-8.5L268-556q-11-11-11-28t11-28q11-11 28-11t28 11l156 156 156-156q11-11 28-11t28 11q11 11 11 28t-11 28L508-372q-6 6-13 8.5t-15 2.5Z"/>
        </svg>
      </button>
      <ul class="sub-menu">
        <div>
          <li class="<?php echo ($current_page == '../workOpportunities/workOpportunities.php') ? 'active' : ''; ?>">
            <a href="../workOpportunities/workOpportunities.php" class="block p-3 pl-8 rounded-lg hover:bg-gray-700">Work Opportunities</a>
          </li>
          <li class="<?php echo ($current_page == '../myWorkOpportunities/myWorkOpportunities.php') ? 'active' : ''; ?>">
            <a href="../myWorkOpportunities/myWorkOpportunities.php" class="block p-3 pl-8 rounded-lg hover:bg-gray-700">My Work Opportunities</a>
          </li>
        </div>
      </ul>
    </li>
    <li>
      <button onclick="toggleSubMenu(this)" class="dropdown-btn flex items-center gap-4 p-3 rounded-lg hover:bg-gray-700 w-full text-left">
        <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
          <path d="M18,15H16V17H18M18,11H16V13H18M20,19H12V17H14V15H12V13H14V11H12V9H20M10,7H8V5H10M10,11H8V9H10M10,15H8V13H10M10,19H8V17H10M6,7H4V5H6M6,11H4V9H6M6,15H4V13H6M6,19H4V17H6M12,7V3H2V21H22V7H12Z" />
        </svg>
        <span>View Organization</span>
        <svg class="ml-auto h-4 w-4 submenu-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 -960 960 960" fill="currentColor">
          <path d="M480-361q-8 0-15-2.5t-13-8.5L268-556q-11-11-11-28t11-28q11-11 28-11t28 11l156 156 156-156q11-11 28-11t28 11q11 11 11 28t-11 28L508-372q-6 6-13 8.5t-15 2.5Z"/>
        </svg>
      </button>
      <ul class="sub-menu">
        <div>
          <li class="<?php echo ($current_page == '../viewOrganization/basicInformation.php') ? 'active' : ''; ?>">
            <a href="../viewOrganization/basicInformation.php" class="block p-3 pl-8 rounded-lg hover:bg-gray-700">Basic Information</a>
          </li>
          <li class="<?php echo ($current_page == '../viewOrganization/ratingScale.php') ? 'active' : ''; ?>">
            <a href="../viewOrganization/ratingScale.php" class="block p-3 pl-8 rounded-lg hover:bg-gray-700">Rating Scale</a>
          </li>
        </div>
      </ul>
    </li>
    <li class="<?php echo ($current_page == '../rateProficiency/rateProficiency.php') ? 'active' : ''; ?>">
      <a href="../rateProficiency/rateProficiency.php" class="flex items-center gap-4 p-3 rounded-lg hover:bg-gray-700">
        <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
          <path d="M12,17.27L18.18,21L16.54,13.97L22,9.24L14.81,8.62L12,2L9.19,8.62L2,9.24L7.45,13.97L5.82,21L12,17.27Z" />
        </svg>
        <span>Rate Proficiency</span>
      </a>
    </li>
    <li class="<?php echo ($current_page == '../generateShortlist/generateShortlist.php') ? 'active' : ''; ?>">
      <a href="../generateShortlist/generateShortlist.php" class="flex items-center gap-4 p-3 rounded-lg hover:bg-gray-700">
        <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
          <path d="M4,9H20V11H4V9M4,13H14V15H4V13Z" />
        </svg>
        <span>Generate Shortlist</span>
      </a>
    </li>
    <li>
      <button onclick="toggleSubMenu(this)" class="dropdown-btn flex items-center gap-4 p-3 rounded-lg hover:bg-gray-700 w-full text-left">
        <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
          <path d="M19 3H5C3.9 3 3 3.9 3 5V19C3 20.1 3.9 21 5 21H19C20.1 21 21 20.1 21 19V5C21 3.9 20.1 3 19 3M9 17H7V10H9V17M13 17H11V7H13V17M17 17H15V13H17V17Z" />
        </svg>
        <span>Skill Gap Reports</span>
        <svg class="ml-auto h-4 w-4 submenu-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 -960 960 960" fill="currentColor">
          <path d="M480-361q-8 0-15-2.5t-13-8.5L268-556q-11-11-11-28t11-28q11-11 28-11t28 11l156 156 156-156q11-11 28-11t28 11q11 11 11 28t-11 28L508-372q-6 6-13 8.5t-15 2.5Z"/>
        </svg>
      </button>
      <ul class="sub-menu">
        <div>
          <li class="<?php echo ($current_page == '../skillGapReports/ratingComparision.php') ? 'active' : ''; ?>">
            <a href="../skillGapReports/ratingComparision.php" class="block p-3 pl-8 rounded-lg hover:bg-gray-700">Rating Comparison</a>
          </li>
          <li class="<?php echo ($current_page == '../skillGapReports/employee_comparison.php') ? 'active' : ''; ?>">
            <a href="../skillGapReports/employee_comparison.php" class="block p-3 pl-8 rounded-lg hover:bg-gray-700">Employees Comparison</a>
          </li>
          <li class="<?php echo ($current_page == '../skillGapReports/skills_comp.php') ? 'active' : ''; ?>">
            <a href="../skillGapReports/skills_comp.php" class="block p-3 pl-8 rounded-lg hover:bg-gray-700">Skill Comparison</a>
          </li>
          <li class="<?php echo ($current_page == '../skillGapReports/organization_front.php') ? 'active' : ''; ?>">
            <a href="../skillGapReports/organization_front.php" class="block p-3 pl-8 rounded-lg hover:bg-gray-700">Employees Comparison (Entire Organization)</a>
          </li>
        </div>
      </ul>
    </li>
    <li>
      <button onclick="toggleSubMenu(this)" class="dropdown-btn flex items-center gap-4 p-3 rounded-lg hover:bg-gray-700 w-full text-left">
        <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
          <path d="M22,21H2V3H4V19H6V10H10V19H12V6H16V19H18V14H22V21Z" />
        </svg>
        <span>Employee Reports</span>
        <svg class="ml-auto h-4 w-4 submenu-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 -960 960 960" fill="currentColor">
          <path d="M480-361q-8 0-15-2.5t-13-8.5L268-556q-11-11-11-28t11-28q11-11 28-11t28 11l156 156 156-156q11-11 28-11t28 11q11 11 11 28t-11 28L508-372q-6 6-13 8.5t-15 2.5Z"/>
        </svg>
      </button>
      <ul class="sub-menu">
        <div>
          <li class="<?php echo ($current_page == '../employeeSkillReport/employeesSkillCount.php') ? 'active' : ''; ?>">
            <a href="../employeeSkillReport/employeesSkillCount.php" class="block p-3 pl-8 rounded-lg hover:bg-gray-700">Employee Skill Count</a>
          </li>
          <li class="<?php echo ($current_page == '../employeeSkillReport/employeesSkillsLavle.php') ? 'active' : ''; ?>">
            <a href="../employeeSkillReport/employeesSkillsLavle.php" class="block p-3 pl-8 rounded-lg hover:bg-gray-700">Employee Skill Level</a>
          </li>
          <li class="<?php echo ($current_page == '../employeeSkillReport/employeesCertificate.php') ? 'active' : ''; ?>">
            <a href="../employeeSkillReport/employeesCertificate.php" class="block p-3 pl-8 rounded-lg hover:bg-gray-700">Employee Certificate</a>
          </li>
        </div>
      </ul>
    </li>
    <li>
      <button onclick="toggleSubMenu(this)" class="dropdown-btn flex items-center gap-4 p-3 rounded-lg hover:bg-gray-700 w-full text-left">
        <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
          <path d="M13.07 10.41A5 5 0 0 0 13.07 4.59A3.39 3.39 0 0 1 15 4A3.5 3.5 0 0 1 15 11A3.39 3.39 0 0 1 13.07 10.41M5.5 7.5A3.5 3.5 0 1 1 9 11A3.5 3.5 0 0 1 5.5 7.5M7.5 7.5A1.5 1.5 0 1 0 9 6A1.5 1.5 0 0 0 7.5 7.5M16 17C13.86 16.22 12.67 15 9 15S4.07 16.31 4 17M15.95 13A5.32 5.32 0 0 1 18 17V19H22V17S22 13.37 15.94 13Z" />
        </svg>
        <span>Recommendations</span>
        <svg class="ml-auto h-4 w-4 submenu-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 -960 960 960" fill="currentColor">
          <path d="M480-361q-8 0-15-2.5t-13-8.5L268-556q-11-11-11-28t11-28q11-11 28-11t28 11l156 156 156-156q11-11 28-11t28 11q11 11 11 28t-11 28L508-372q-6 6-13 8.5t-15 2.5Z"/>
        </svg>
      </button>
      <ul class="sub-menu">
        <div>
          <li class="<?php echo ($current_page == '../manageRecommendations/requestRecommendation.php') ? 'active' : ''; ?>">
            <a href="../manageRecommendations/requestRecommendation.php" class="block p-3 pl-8 rounded-lg hover:bg-gray-700">Request Recommendations</a>
          </li>
          <li class="<?php echo ($current_page == '../manageRecommendations/viewRecommendations.php') ? 'active' : ''; ?>">
            <a href="../manageRecommendations/viewRecommendations.php" class="block p-3 pl-8 rounded-lg hover:bg-gray-700">View Recommendations</a>
          </li>
        </div>
      </ul>
    </li>
    <li class="<?php echo ($current_page == '../orgnizationChart/organizationChart.php') ? 'active' : ''; ?>">
      <a href="../orgnizationChart/organizationChart.php" class="flex items-center gap-4 p-3 rounded-lg hover:bg-gray-700">
        <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
          <path d="M9,2V8H11V11H5C3.89,11 3,11.89 3,13V16H1V22H7V16H5V13H11V16H9V22H15V16H13V13H19V16H17V22H23V16H21V13C21,11.89 20.11,11 19,11H13V8H15V2H9Z" />
        </svg>
        <span>Organization Chart</span>
      </a>
    </li>
  </ul>
</nav>

<style>
  #sidebar svg {
    fill: #FFFFFF;
  }
</style>
  
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const toggleButton = document.getElementById('toggle-btn');
            sidebar.classList.toggle('close');
            toggleButton.classList.toggle('rotate');
            closeAllSubMenus();
        }

        function toggleSubMenu(button) {
            const sidebar = document.getElementById('sidebar');
            const submenu = button.nextElementSibling;
            const isShowing = submenu.classList.contains('show');

            closeAllSubMenus();

            if (!isShowing) {
                submenu.classList.add('show');
                button.classList.add('rotate');
            }

            if (sidebar.classList.contains('close')) {
                sidebar.classList.remove('close');
                document.getElementById('toggle-btn').classList.remove('rotate');
            }
        }

        function closeAllSubMenus() {
            const submenus = document.querySelectorAll('.sub-menu.show');
            const buttons = document.querySelectorAll('.dropdown-btn.rotate');
            submenus.forEach(submenu => submenu.classList.remove('show'));
            buttons.forEach(button => button.classList.remove('rotate'));
        }

        function toggleProfileMenu() {
            const dropdown = document.querySelector('.profile-dropdown');
            dropdown.classList.toggle('show');
        }

        // Close profile dropdown when clicking outside
        document.addEventListener('click', function(event) {
            const profileMenu = document.querySelector('.profile-menu');
            if (!profileMenu.contains(event.target)) {
                const dropdown = document.querySelector('.profile-dropdown');
                dropdown.classList.remove('show');
            }
        });
    </script>
</body>
</html>