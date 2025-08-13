<?php require("includes/auth.php"); include("includes/header.php"); ?>
<div class="container mt-5">
    <h3>Ask a New Question</h3>
    <form method="POST" action="actions/add_question.php">
        <div class="mb-3">
            <label>Ask Your Question Here</label>
            <input type="text" name="title" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary">Submit Question</button>
    </form>
</div>
<?php include("includes/footer.php"); ?>
