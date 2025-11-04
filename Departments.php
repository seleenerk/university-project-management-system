Departments
<?php
$q = $_GET['q'];
?>
<h1> Departments </h1>
<?php
if (empty($q))
{
    ?>
    Choose a sub menu on left side navigation menu.
    <?php
    die;
}

if ($q == "ins")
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
        "select i.iname from instructor i where i.dname = ?;",
        array("iname" => "Instrucor Name"),
        array($_POST['department']),
        "s");
?>
<?php
} 
else if ($q == "asl") 
{
    ?>
    <?= handleQueryWithTable(
        "select I.dName, AVG(I.baseSal) as aveSalary from instructor I GROUP BY I.dName;",
        array("dName" => "Department Name", "aveSalary" => "Average Salary"),
        array(),
        "");
?>
<?php
}
?>