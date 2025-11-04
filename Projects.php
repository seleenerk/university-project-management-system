<?php
$q = $_GET['q'];
?>
<h1> Projects</h1>
<?php
if (empty($q))
{
    ?>
    Choose a sub menu on left side navigation menu.
    <?php
    die;
}

if($q == "dep")
{
    if (empty($_POST['department']))
    {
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
        "select P.pName from project P where P.controllingDName = ?;",
        array("pName" => "Project Name"),
        array($_POST['department']),
        "s");
?>
<?php
} 
else if($q == "alp")
{
    if (empty($_POST['project']))
    {
        ?>
        <form method="POST" action="<?= $_SERVER['REQUEST_URI']; ?>">
            Choose a jop: <?= handleComboBoxInput("SELECT `pName` FROM `project`", "pName", "pName", "project"); ?>
            <button type='submit'>Send</button>
        </form>
        <?php
        die;
    }
    ?>
    <?= handleQueryWithTable(
        "select S.studentname, PS.pName as projectName
        from project_has_gradstudent PS join student S on PS.Gradssn = S.ssn
        where PS.pName = ?
        UNION
        select I.iname , PI.pName as projectName
        from project_has_instructor PI JOIN instructor I on PI.issn = I.ssn
        where PI.pName = ?",
        array("studentname"=>"Strudent Name", "projectName" => "Project Name"),
        array($_POST['project'], $_POST['project']),
        "ss");
?>
<?php
}
else if($q == "pay")
{
    if (empty($_POST['pay']))
    {
        ?>
        <form method="POST" action="<?= $_SERVER['REQUEST_URI']; ?>">
            Enter extra payment:<input name='pay' value='' /><br />
            <button type='submit'>Send</button>
        </form>
        <?php
        die;
    }
    ?>
    <?= handleQueryWithTable(
        "select PI.issn, instructor.iname, ?*sum(PI.workinghour) as extraPayment
        from project_has_instructor PI JOIN instructor on PI.issn = instructor.ssn
        group BY PI.issn",
        array("issn"=>"Instructor SSN", "iname" => "Instructor Name", "extraPayment"=>"Extra Payment"),
        array($_POST['pay']),
        "d");
?>
<?php
} if ($q == "ove")
{
    if (empty($_POST['year']))
    {
        ?>
        <form method="POST" action="<?= $_SERVER['REQUEST_URI']; ?>">
            Year:<input name='year' value='' /><br />
            Semester:<input name='semester' value='' /><br />
            <button type='submit'>Send</button>
        </form>
        <?php
        die;
    }
    ?>
    <?= handleQueryWithTable(
            "select I.ssn, (sum(course.numHours)-10)*50 as extraCoursePayment, COUNT(DISTINCT gradstudent.ssn)*25 as gradStudentsPayment, sum(PI.workinghour)*100 as projectPayment
             from ((instructor I left outer JOIN (sectionn NATURAL JOIN course )on I.ssn = sectionn.issn)  
            left outer join gradstudent on I.ssn = gradstudent.supervisorSsn)
             left outer join project_has_instructor PI on I.ssn = PI.issn
             where (sectionn.yearr = ? and sectionn.semester=? ) or (sectionn.yearr is null and sectionn.semester is null)
             GROUP BY I.ssn",
             array("ssn"=>"Instructor SSN", "extraCoursePayment" => "Extra Course", "gradStudentsPayment"=>"Grad. Student", "projectPayment"=>"Project"),
            array($_POST['year'], $_POST['semester']),
            "ii"); ?>
<?php
}
?>