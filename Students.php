<?php
$q = $_GET['q'];
?>
<h1> Students</h1>
<?php
if (empty($q))
{
    ?>
    Choose a sub menu on left side navigation menu.
    <?php
    die;
}

if ($q == "mco")
{
    if (empty($_POST['student']))
    {
        ?>
            <form method="POST" action="<?= $_SERVER['REQUEST_URI']; ?>">
                Choose a student: <?= handleComboBoxInput("SELECT `gradorUgrad`, `studentname` FROM `student`", "gradorUgrad", "studentname", "student"); ?><br />
                <button type='submit'>Send</button>
            </form>
            <?php
            die;
    }
    ?>
    <?= handleQueryWithTable(
            "select courseCode, courseName, dName from curricula 
             LEFT JOIN `course` ON `course`.`courseCode` = `curricula`.`currCode`
             where `curricula`.`gradOrUrad` = ?",
            array("courseCode" => "Course Code", "courseName" => "Course Name", "dName" => "Department"),
            array($_POST['student']),
            "s"); ?>
    <?php
} 
else if ($q == "prw")
{
    if (empty($_POST['student']))
    {
        ?>
            <form method="POST" action="<?= $_SERVER['REQUEST_URI']; ?>">
                Choose a student: <?= handleComboBoxInput("SELECT `ssn`, `studentname` FROM `student` where gradorUGrad = 1", "ssn", "studentname", "student"); ?><br />
                <button type='submit'>Send</button>
            </form>
            <?php
            die;
    }
    ?>
    <?= handleQueryWithTable(
            "select studentname, pName from project_has_gradstudent
             LEFT JOIN `student` ON `student`.`ssn` = `project_has_gradstudent`.`Gradssn`
             where `project_has_gradstudent`.`Gradssn` = ?",
            array("studentname" => "Student Name", "pName" => "Proje"),
            array($_POST['student']),
            "s"); ?>
    <?php
} 
else if ($q == "svi")
{
    if (empty($_POST['student']))
    {
        ?>
            <form method="POST" action="<?= $_SERVER['REQUEST_URI']; ?>">
                Choose a student: <?= handleComboBoxInput("SELECT `ssn`, `studentname` FROM `student` where gradorUGrad = 1", "ssn", "studentname", "student"); ?><br />
                <button type='submit'>Send</button>
            </form>
            <?php
            die;
    }
    ?>
    <?= handleQueryWithTable(
            "select studentname, iname from gradstudent
             LEFT JOIN `instructor` ON `instructor`.`ssn` = `gradstudent`.`supervisorSsn`
             LEFT JOIN `student` ON `student`.`ssn` = `gradstudent`.`ssn`
             where `gradstudent`.`ssn` = ?",
            array("studentname" => "Student Name", "iname" => "Instructor"),
            array($_POST['student']),
            "s"); ?>
    <?php
} 
else if ($q == "dep")
{
    if (empty($_POST['student']))
    {
        ?>
            <form method="POST" action="<?= $_SERVER['REQUEST_URI']; ?>">
                Choose a student: <?= handleComboBoxInput("SELECT `studentid`, `studentname` FROM `student`", "studentid", "studentname", "student"); ?><br />
                <button type='submit'>Send</button>
            </form>
            <?php
            die;
    }
    ?>
    <?= handleQueryWithTable(
            "select studentname, dName from student
             where studentid = ?",
            array("studentname" => "Student Name", "dName" => "Department"),
            array($_POST['student']),
            "s"); ?>
    <?php
} 
else if ($q == "adv")
{
    if (empty($_POST['student']))
    {
        ?>
            <form method="POST" action="<?= $_SERVER['REQUEST_URI']; ?>">
                Choose a student: <?= handleComboBoxInput("SELECT `studentid`, `studentname` FROM `student`", "studentid", "studentname", "student"); ?><br />
                <button type='submit'>Send</button>
            </form>
            <?php
            die;
    }
    ?>
    <?= handleQueryWithTable(
            "select studentname, iname from student 
             LEFT JOIN `instructor` ON `instructor`.`ssn` = `student`.`advisorSsn`
             where studentid = ?",
            array("studentname" => "Student Name", "iname" => "Advisor Name"),
            array($_POST['student']),
            "s"); ?>
    <?php
} 
else if ($q == "typ")
{
    if (empty($_POST['student']))
    {
        ?>
            <form method="POST" action="<?= $_SERVER['REQUEST_URI']; ?>">
                Choose a student: <?= handleComboBoxInput("SELECT `studentid`, `studentname` FROM `student`", "studentid", "studentname", "student"); ?><br />
                <button type='submit'>Send</button>
            </form>
            <?php
            die;
    }
    ?>
    <?= handleQueryWithTable(
            "select studentname, gradorUgrad from student where studentid = ?",
            array("studentname" => "Student Name", "gradorUgrad" => "0=G/1=U"),
            array($_POST['student']),
            "s"); ?>
    <?php
} 
else if ($q == "cou")
{
    if (empty($_POST['course']))
    {
        ?>
        <form method="POST" action="<?= $_SERVER['REQUEST_URI']; ?>">
            Choose a course: <?= handleComboBoxInput("SELECT `courseCode`, `courseName` FROM `course`", "courseCode", "courseName", "course"); ?><br />
            Year:<input name='year' value='' /><br />
            Semester:<input name='semester' value='' /><br />
            <button type='submit'>Send</button>
        </form>
        <?php
        die;
    }
    ?>
    <?= handleQueryWithTable(
            "select s.studentname from enrollment e, student s
            where e.yearr=? and e.semester = ? and e.courseCode = ? and e.sssn = s.ssn",
            array("studentname" => "Student Name"),
            array($_POST['year'], $_POST['semester'], $_POST['course']),
            "iis"); ?>
<?php
}
else if ($q == "stu")
{
    if (empty($_POST['student']))
    {
        ?>
            <form method="POST" action="<?= $_SERVER['REQUEST_URI']; ?>">
                Choose a student: <?= handleComboBoxInput("SELECT `studentid`, `studentname` FROM `student`", "studentid", "studentname", "student"); ?><br />
                <button type='submit'>Send</button>
            </form>
            <?php
            die;
    }
    ?>
    <?= handleQueryWithTable(
            "select c.courseCode, c.courseName, c.ects
            from course c
            where c.courseCode in (select cu.courseCode
            from  curriculacourses CU, student S
            where s.studentid = ? and s.currCode = CU.currCode and s.dname =CU.dname )",
            array("courseCode" => "Course Code", "courseName" => "Course Name"),
            array($_POST['student']),
            "s"); ?>
    <?php
} 
else if ($q == "gra")
{
    if (empty($_POST['student']))
    {
        ?>
            <form method="POST" action="<?= $_SERVER['REQUEST_URI']; ?>">
                Choose a student: <?= handleComboBoxInput("SELECT `ssn`, `studentname` FROM `student`", "ssn", "studentname", "student"); ?><br />
                <button type='submit'>Send</button>
            </form>
            <?php
            die;
    }
    ?>
    <?= handleQueryWithTable(
            "select E.courseCode, E.yearr, E.semester, E.grade
            from enrollment E
            where E.sssn = ?",
            array("courseCode" => "Course Code", "yearr" => "Year", "semester" => "Semester", "grade" => "Grade"),
            array($_POST['student']),
            "s"); ?>
    <?php
}
if ($q == "ags")
{
    if (empty($_POST['course']))
    {
        ?>
        <form method="POST" action="<?= $_SERVER['REQUEST_URI']; ?>">
            Choose a course: <?= handleComboBoxInput("SELECT `courseCode`, `courseName` FROM `course`", "courseCode", "courseName", "course"); ?><br />
            Choose a student: <?= handleComboBoxInput("SELECT `ssn`, `studentname` FROM `student`", "ssn", "studentname", "student"); ?><br /><br />
            <button type='submit'>Send</button>
        </form>
        <?php
        die;
    }
    ?>
    <?= handleQueryWithTable(
            "select STE.examname, sum(GPQ.pointsEarned)  
            from studenttakingexam STE NATURAL JOIN gradesperquestion GPQ
            where STE.courseCode=? and STE.sssn=?
            GROUP by STE.examname, STE.yearr,STE.semester",
            array("examname" => "Exam Name", "pointsEarned" => "Total Grade"),
            array($_POST['course'], $_POST['student']),
            "ss"); ?>
<?php
}
else if ($q == "alp")
{
    if (empty($_POST['course']))
    {
        ?>
        <form method="POST" action="<?= $_SERVER['REQUEST_URI']; ?>">
            Choose a course: <?= handleComboBoxInput("SELECT `courseCode`, `courseName` FROM `course`", "courseCode", "courseName", "course"); ?><br />
            Choose an exam : <?= handleComboBoxInput("SELECT `examname` FROM `examofsection`", "examname", "examname", "exam"); ?><br />
            Year:<input name='year' value='' /><br />
            Semester:<input name='semester' value='' /><br />
            <button type='submit'>Send</button>
        </form>
        <?php
        die;
    }
    ?>
    <?= handleQueryWithTable(
            "select sssn, qno, pointsEarned 
            from gradesperquestion 
            where courseCode=? and examname=? and semester=? and yearr=?;",
            array("sssn" => "SSN", "qno" => "Quarter No", "pointsEarned" => "Total Points", ),
            array($_POST['course'], $_POST['exam'], $_POST['year'], $_POST['semester']),
            "ssii"); ?>
<?php
}
else if ($q == "cse")
{
    if (empty($_POST['course']))
    {
        ?>
        <form method="POST" action="<?= $_SERVER['REQUEST_URI']; ?>">
            Choose a course: <?= handleComboBoxInput("SELECT `courseCode`, `courseName` FROM `course`", "courseCode", "courseName", "course"); ?><br />
            Choose an instructor: <?= handleComboBoxInput("SELECT `iname` FROM `instructor`", "iname", "iname", "instructor"); ?><br/>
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
        "select s.studentname
        from enrollment e, student s, instructor i
        where e.yearr=? and e.semester = ? and e.courseCode = ? and e.sssn = s.ssn and 
        i.iname = ? and i.ssn= e.issn and e.sectionId = ?",
        array("studentname" => "Student Name"),
        array($_POST['year'], $_POST['semester'], $_POST['course'], $_POST['instructor'], $_POST['section']),
        "iissi"); ?>
<?php
}
else if ($q == "ttb")
{
    if (empty($_POST['student']))
    {
        ?>
        <form method="POST" action="<?= $_SERVER['REQUEST_URI']; ?>">
            Choose a student: <?= handleComboBoxInput("SELECT `ssn`, `studentname` FROM `student`", "ssn", "studentname", "student"); ?><br />
            Year:<input name='year' value='' /><br />
            Semester:<input name='semester' value='' /><br />
            <button type='submit'>Send</button>
        </form>
        <?php
        die;
    }
    ?>
    <?= handleQueryWithTable(
        "SELECT E.courseCode, E.sectionId, W.dayy,W.hourr
        FROM weeklyschedule W NATURAL JOIN enrollment E
        where E.sssn = ? and E.semester = ? and E.yearr=?",
        array("courseCode" => "Course Code", "sectionId" => "Section Id", "dayy" => "Day", "hourr" => "Hour"),
        array($_POST['student'], $_POST['semester'], $_POST['year']),
        "sii"); ?>
<?php
}
?>