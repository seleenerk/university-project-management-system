<?php
$q = $_GET['q'];
?>
<h1> Instructors</h1>
<?php
if (empty($q))
{
    ?>
    Choose a sub menu on left side navigation menu.
    <?php
    die;
}

if ($q == "exr")
{
    if (empty($_POST['exam']))
    {
        ?>
        <form method="POST" action="<?= $_SERVER['REQUEST_URI']; ?>">
            Choose an exam: <?= handleComboBoxInput("SELECT DISTINCT `examname` FROM `examofsection`", "examname", "examname", "exam"); ?><br/>
            <button type='submit'>Send</button>
        </form>
        <?php
        die;
    }
    ?>
    <?= handleQueryWithTable(
            "SELECT `courseCode`, `qno`,`qpoints` FROM `questionofexam` WHERE `examname` = ? ORDER BY `courseCode`;",
            array("courseCode" => "Course Code", "qno" => "Question No", "qpoints" => "Question Points"),
            array($_POST['exam']),
            "s"); ?>
<?php
}
else if ($q == "exa")
{
    if (empty($_POST['instructor']))
    {
        ?>
        <form method="POST" action="<?= $_SERVER['REQUEST_URI']; ?>">
            Choose an instructor: <?= handleComboBoxInput("SELECT `ssn`, `iname` FROM `instructor`", "ssn", "iname", "instructor"); ?><br/>
            Year:<input name='year' value='' /><br />
            Semester:<input name='semester' value='' /><br />
            <button type='submit'>Send</button>
        </form>
        <?php
        die;
    }
    ?>
    <?= handleQueryWithTable(
            "SELECT `examname` FROM `examofsection` 
            WHERE `issn` = ? AND `yearr`= ? AND `semester` = ?;",
            array("examname" => "Exam Name"),
            array($_POST['instructor'], $_POST['yearr'], $_POST['semester']),
            "sii"); ?>
<?php
}
else if ($q == "spv")
{
    if (empty($_POST['instructor']))
    {
        ?>
        <form method="POST" action="<?= $_SERVER['REQUEST_URI']; ?>">
            Choose an instructor: <?= handleComboBoxInput("SELECT `ssn`, `iname` FROM `instructor`", "ssn", "iname", "instructor"); ?><br/>
            <button type='submit'>Send</button>
        </form>
        <?php
        die;
    }
    ?>
    <?= handleQueryWithTable(
            "SELECT `studentname` FROM `project_has_gradstudent` 
            LEFT JOIN `student` ON `student`.`ssn` = `project_has_gradstudent`.`Gradssn` 
            WHERE `leadSsn` = ?;",
            array("studentname" => "Student Name"),
            array($_POST['instructor']),
            "s"); ?>
<?php
}
else if ($q == "wpr")
{
    if (empty($_POST['instructor']))
    {
        ?>
        <form method="POST" action="<?= $_SERVER['REQUEST_URI']; ?>">
            Choose an instructor: <?= handleComboBoxInput("SELECT `ssn`, `iname` FROM `instructor`", "ssn", "iname", "instructor"); ?><br/>
            <button type='submit'>Send</button>
        </form>
        <?php
        die;
    }
    ?>
    <?= handleQueryWithTable(
            "SELECT `pName` FROM `project_has_instructor` WHERE `issn` = ?; ",
            array("pName" => "Project Name"),
            array($_POST['instructor']),
            "s"); ?>
<?php
}
else if ($q == "lpr")
{
    if (empty($_POST['instructor']))
    {
        ?>
        <form method="POST" action="<?= $_SERVER['REQUEST_URI']; ?>">
            Choose an instructor: <?= handleComboBoxInput("SELECT `ssn`, `iname` FROM `instructor`", "ssn", "iname", "instructor"); ?><br/>
            <button type='submit'>Send</button>
        </form>
        <?php
        die;
    }
    ?>
    <?= handleQueryWithTable(
            "SELECT `pName` FROM `project_has_instructor` WHERE `leadSsn` = ?; ",
            array("pName" => "Project Name"),
            array($_POST['instructor']),
            "s"); ?>
<?php
}
else if ($q == "stc")
{
    if (empty($_POST['course']))
    {
        ?>
        <form method="POST" action="<?= $_SERVER['REQUEST_URI']; ?>">
            Choose a course: <?= handleComboBoxInput("SELECT `courseCode`, `courseName` FROM `course`", "courseCode", "courseName", "course"); ?><br />
            <button type='submit'>Send</button>
        </form>
        <?php
        die;
    }
    ?>
    <?= handleQueryWithTable(
            "SELECT `studentname` FROM `enrollment` LEFT JOIN `student` ON `student`.`ssn` = `enrollment`.`sssn` WHERE `courseCode` = ?; ",
            array("studentname" => "Student Name"),
            array($_POST['course']),
            "s"); ?>
<?php
}
else if ($q == "wea")
{
    if (empty($_POST['instructor']))
    {
        ?>
        <form method="POST" action="<?= $_SERVER['REQUEST_URI']; ?>">
            Choose an instructor: <?= handleComboBoxInput("SELECT `ssn`, `iname` FROM `instructor`", "ssn", "iname", "instructor"); ?><br/>
            <button type='submit'>Send</button>
        </form>
        <?php
        die;
    }
    ?>
    <?= handleQueryWithTable(
            "SELECT `courseCode`,`sectionId`,`dayy`,`hourr` FROM `weeklyschedule` WHERE `issn` = ? ORDER BY `dayy`,`hourr`;",
            array("courseCode" => "Course Code", "sectionId" => "Section", "dayy" => "Day", "hourr" => "Hour"),
            array($_POST['instructor']),
            "s"); ?>
<?php
}
else if ($q == "tea")
{
    if (empty($_POST['instructor']))
    {
        ?>
        <form method="POST" action="<?= $_SERVER['REQUEST_URI']; ?>">
        Choose an instructor: <?= handleComboBoxInput("SELECT `ssn`, `iname` FROM `instructor`", "ssn", "iname", "instructor"); ?><br/>
            <button type='submit'>Send</button>
        </form>
        <?php
        die;
    }
    ?>
    <?= handleQueryWithTable(
            "SELECT distinct `course`.`courseCode`, `courseName` FROM `sectionn` 
            LEFT JOIN `course` ON `course`.`courseCode` = `sectionn`.`courseCode` 
            LEFT JOIN `instructor` ON `instructor`.`ssn` = `sectionn`.`issn` 
            WHERE `sectionn`.`issn` = ?; ",
            array("courseCode" => "Course Code", "courseName" => "Course Name"),
            array($_POST['instructor']),
            "s"); ?>
<?php
}
else if ($q == "stu")
{
    if (empty($_POST['department']))
    {
        ?>
        <form method="POST" action="<?= $_SERVER['REQUEST_URI']; ?>">
            Choose a departmant: Choose a departmant: <?= handleComboBoxInput("SELECT `dName` FROM `department`", "dName", "dName", "department"); ?>
            <button type='submit'>Send</button>
        </form>
        <?php
        die;
    }
    ?>
    <?= handleQueryWithTable(
            "select s.studentid, s.studentname, s.gradorugrad, e.email from Student s, emails e
            where s.dname = ? and e.sssn = s.ssn;;",
            array("studentid" => "Student Id", "studentname" => "Student Name", "gradorugrad" => "G/U", "email" => "Email"),
            array($_POST['department']),
            "s"); ?>
<?php
}
else if ($q == "adv")
{
    if (empty($_POST['department']))
    {
        $query = "SELECT `dName` FROM `department`";
        $departments = getQuery($query);
        ?>
            <form method="POST" action="<?= $_SERVER['REQUEST_URI']; ?>">
                Choose a departmant: <?= handleComboBoxInput("SELECT `dName` FROM `department`", "dName", "dName", "department"); ?>
                <button type='submit'>Send</button>
            </form>
            <?php
            die;
    }
    ?>
    <?= handleQueryWithTable(
            "select s.studentid, s.studentname, i.iname
            from Student s, instructor i where s.dname = ? and i.ssn = s.advisorSsn;",
            array("studentid" => "Student Id", "studentname" => "Student Name", "iname" => "Instrucor Name"),
            array($_POST['department']),
            "s"); ?>
    <?php
}
else if ($q == "cou")
{
    if (empty($_POST['instructor']))
    {
        ?>
            <form method="POST" action="<?= $_SERVER['REQUEST_URI']; ?>">
                Choose an instructor: <?= handleComboBoxInput("SELECT `ssn`, `iname` FROM `instructor`", "ssn", "iname", "instructor"); ?><br/>
                Year:<input name='year' value=''/><br/>
                Semester:<input name='semester' value=''/><br/>
                <button type='submit'>Send</button>
            </form>
            <?php
            die;
    }
    ?>
    <?= handleQueryWithTable(
            "select distinct c.courseCode, c.courseName, c.ects from course c, sectionn s
            where s.issn = ? and s.yearr=? and s.semester = ? and s.courseCode = c.courseCode",
            array("courseCode" => "Course Code", "courseName" => "Course Name", "ects" => "Hours"),
            array($_POST['instructor'], $_POST['year'], $_POST['semester']),
            "sii"); ?>
    <?php
}
else if ($q == "fre")
{
    if (empty($_POST['year']))
    {
        ?>
            <form method="POST" action="<?= $_SERVER['REQUEST_URI']; ?>">
                Year:<input name='year' value=''/><br/>
                Semester:<input name='semester' value=''/><br/>
                <button type='submit'>Send</button>
            </form>
            <?php
            die;
    }
    ?>
    <?= handleQueryWithTable(
            "select i.iname from instructor i where i.ssn not in (select s.issn from sectionn s
             where s.yearr=? and s.semester = ?)",
            array("iname" => "Instructor Name"),
            array($_POST['year'], $_POST['semester']),
            "ii"); ?>
    <?php
}
if ($q == "gra")
{
    if (empty($_POST['course']))
    {
        ?>
            <form method="POST" action="<?= $_SERVER['REQUEST_URI']; ?>">
                Choose a course: <?= handleComboBoxInput("SELECT `courseCode`, `courseName` FROM `course`", "courseCode", "courseName", "course"); ?><br />
                Year:<input name='year' value=''/><br/>
                Semester:<input name='semester' value=''/><br/>
                <button type='submit'>Send</button>
            </form>
            <?php
            die;
    }
    ?>
    <?= handleQueryWithTable(
            "select E.courseCode, E.sectionId, E.sssn, E.grade
            from enrollment E
            where E.courseCode = ? and E.yearr = ? and E.semester = ?;",
            array("courseCode" => "Course Code", "sectionId" => "Course Name", "sssn" => "SSN"),
            array($_POST['course'], $_POST['year'], $_POST['semester']),
            "sii"); ?>
    <?php
}
else if ($q == "frh")
{
    if (empty($_POST['course']))
    {
        ?>
        <form method="POST" action="<?= $_SERVER['REQUEST_URI']; ?>">
            Choose a course: <?= handleComboBoxInput("SELECT `courseCode`, `courseName` FROM `course`", "courseCode", "courseName", "course"); ?><br />
            Choose an instructor: <?= handleComboBoxInput("SELECT `ssn`, `iname` FROM `instructor`", "ssn", "iname", "instructor"); ?><br/>
            Choose a section: <?= handleComboBoxInput("SELECT distinct `sectionId` FROM `sectionn`", "sectionId", "sectionId", "section"); ?><br />
            Year:<input name='year' value='' /><br />
            Semester:<input name='semester' value='' /><br />
            <button type='submit'>Send</button>
        </form>
        <?php
        die;
    }
    ?>
    <?= handleQueryWithTable(
            "select T.dayy, T.hourr
            from timeslot T
            where (T.dayy, T.hourr) not in (SELECT W.dayy, W.hourr
            from enrollment E NATURAL JOIN weeklyschedule W
            where E.yearr=? and  
            E.semester = ? and 
            E.sssn in (SELECT E2.sssn
            from enrollment E2
            where E2.sssn = E.sssn and E2.issn= ? and 
            E2.courseCode=? and E2.sectionId = ? 
            and E2.yearr=? and  E2.semester = ?));",
            array("dayy" => "Day", "hourr" => "Hour"),
            array($_POST['year'], $_POST['semester'], $_POST['instructor'], $_POST['course'], $_POST['section'], $_POST['year'], $_POST['semester']),
            "iissiii"); ?>
<?php
}
?>