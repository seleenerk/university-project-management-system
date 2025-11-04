<?php
require_once("init.php");
?>
<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>COMP2222 Database Systems</title>
<style>
body {
  font-family: "Lato", sans-serif;
}

.sidenav {
  height: 100%;
  width: 200px;
  position: fixed;
  z-index: 1;
  top: 0;
  left: 0;
  background-color: #111;
  overflow-x: hidden;
  padding-top: 20px;
}

.sidenav a {
  padding: 6px 8px 6px 16px;
  text-decoration: none;
  font-size: 25px;
  color: #818181;
  display: block;
}

.sidenav a:hover {
  color: #f1f1f1;
}

.main {
  margin-left: 200px; /* Same as the width of the sidenav */
  font-size: 28px; /* Increased text to enable scrolling */
  padding: 0px 10px;
}

.secoundmenuitem {
  background-color: #262626;
  padding-left: 15px;
  font-size: 12px;
}
.secoundmenuitemA {
    font-size: 15px;
}

@media screen and (max-height: 450px) {
  .sidenav {padding-top: 15px;}
  .sidenav a {font-size: 18px;}
}

table, th, td {
  border: 1px solid black;
  border-collapse: collapse;
}
td {
  background-color: #96D4D4;
}
</style>
</head>
<body>

<div class="sidenav">
  <a href="/"><h1>Home</h1></a>
  <a href="?page=Ins">Instructors</a>
<?php
if ($_GET['page'] == 'Ins') {
?>
  <div class="secoundmenuitem">
    <a href="?page=Ins&q=tea"><p class="secoundmenuitemA">Teaching Courses</p></a>
    <a href="?page=Ins&q=wea"><p class="secoundmenuitemA">Weekly Schedule</p></a>
    <a href="?page=Ins&q=stc"><p class="secoundmenuitemA">Students of Course</p></a>
    <a href="?page=Ins&q=cou"><p class="secoundmenuitemA">Courses - 4</p></a>
    <a href="?page=Ins&q=gra"><p class="secoundmenuitemA">Courses' Grades - 11</p></a>
    <a href="?page=Ins&q=stu"><p class="secoundmenuitemA">Students - 1</p></a>
    <a href="?page=Ins&q=fre"><p class="secoundmenuitemA">Schedule - 5</p></a>
    <a href="?page=Ins&q=frh"><p class="secoundmenuitemA">Free Hours - 14</p></a>
    <a href="?page=Ins&q=lpr"><p class="secoundmenuitemA">Leading Projects</p></a>
    <a href="?page=Ins&q=wpr"><p class="secoundmenuitemA">Working Projects</p></a>
    <a href="?page=Ins&q=adv"><p class="secoundmenuitemA">Advising Student - 2</p></a>
    <a href="?page=Ins&q=spv"><p class="secoundmenuitemA">SuperV Student</p></a>
    <a href="?page=Ins&q=exa"><p class="secoundmenuitemA">Exams</p></a>
    <a href="?page=Ins&q=exr"><p class="secoundmenuitemA">Exams Results</p></a>
    <a href="?page=Ins&q=fre"><p class="secoundmenuitemA">Free Instructor - 5</p></a>
</div>
<?php
}
?>
  <a href="?page=Stu">Students</a>
<?php
if ($_GET['page'] == 'Stu') {
?>
  <div class="secoundmenuitem">
    <a href="?page=Stu&q=typ"><p class="secoundmenuitemA">Student Type</p></a>
    <a href="?page=Stu&q=adv"><p class="secoundmenuitemA">Advisor</p></a>
    <a href="?page=Stu&q=dep"><p class="secoundmenuitemA">Department</p></a>
    <a href="?page=Stu&q=svi"><p class="secoundmenuitemA">Super Visor</p></a>
    <a href="?page=Stu&q=prw"><p class="secoundmenuitemA">Projects</p></a>
    <a href="?page=Stu&q=mco"><p class="secoundmenuitemA">Must Course</p></a>
    <a href="?page=Stu&q=ags"><p class="secoundmenuitemA">All Grades - 12</p></a>
    <a href="?page=Stu&q=cou"><p class="secoundmenuitemA">Course Taken - 6</p></a>
    <a href="?page=Stu&q=stu"><p class="secoundmenuitemA">Course - 8</p></a>
    <a href="?page=Stu&q=gra"><p class="secoundmenuitemA">Grade Report - 10</p></a>
    <a href="?page=Stu&q=alp"><p class="secoundmenuitemA">All Points - 13</p></a>
    <a href="?page=Stu&q=cse"><p class="secoundmenuitemA">Course Section - 7</p></a>
    <a href="?page=Stu&q=ttb"><p class="secoundmenuitemA">Time Table - 9</p></a>
  </div>
<?php
}
?>
  <a href="?page=Dep">Departments</a>
  <?php
if ($_GET['page'] == 'Dep') {
?>
  <div class="secoundmenuitem">
    <a href="?page=Dep&q=ins"><p class="secoundmenuitemA">Instructors - 3</p></a>
    <a href="?page=Dep&q=asl"><p class="secoundmenuitemA">Average Salary - 19</p></a>
  </div>
<?php
}
?>
  <a href="?page=Pro">Projects</a>
  <?php
if ($_GET['page'] == 'Pro') {
?>
  <div class="secoundmenuitem">
    <a href="?page=Pro&q=dep"><p class="secoundmenuitemA">Depart.'s Project - 15</p></a>
    <a href="?page=Pro&q=alp"><p class="secoundmenuitemA">All People - 16</p></a>
    <a href="?page=Pro&q=pay"><p class="secoundmenuitemA">Payment - 17</p></a>
    <a href="?page=Pro&q=ove"><p class="secoundmenuitemA">Overall Payment - 18</p></a>
  </div>
<?php
}
?>
</div>

<div class="main">
<?php
if ($_GET['page'] == 'Ins') {
    include('Instructors.php');
} else if ($_GET['page'] == 'Stu') {
    include('Students.php');
} else if ($_GET['page'] == 'Dep') {
    include('Departments.php');
} else if ($_GET['page'] == 'Pro') {
    include('Projects.php');
} else  {
?>
  <h2>Hoş Geldiniz.</h2>
  <p>Sol taraftaki menüden işleminizi seçin.</p>
<?php
}
?>
</div>
   
</body>
</html> 