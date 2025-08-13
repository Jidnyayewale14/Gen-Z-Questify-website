<?php
// Include the database connection and the header file.
require("includes/db.php"); 
include("includes/header.php");

// --- Database Queries ---

// Fetch the top 5 most answered questions to feature them.
// A LEFT JOIN is used to include questions that may not have answers yet.
$featured = $pdo->query("
    SELECT q.*, COUNT(a.id) as answer_count
    FROM questions q
    LEFT JOIN answers a ON q.id = a.question_id
    GROUP BY q.id 
    ORDER BY answer_count DESC 
    LIMIT 6
")->fetchAll();

// Fetch the 6 most recently created questions.
$recent = $pdo->query("
    SELECT * FROM questions 
    ORDER BY created_at DESC 
    LIMIT 6
")->fetchAll();
?>

<!-- Custom CSS for the page -->
<style>
    .hero-banner {
        /* Background image with a semi-transparent overlay */
        background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url('https://images.unsplash.com/photo-1457369804613-52c61a468e7d?q=80&w=2070&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D');
        background-size: cover;
        background-position: center;
        color: #ffffff; /* White text color for better contrast */
    }

    /* Animation for elements fading in from the bottom */
    .hero-banner h1, .hero-banner p, .hero-banner .btn {
        animation: fadeInUp 0.8s ease-out forwards;
        opacity: 0;
    }

    /* Staggering the animation for a smoother effect */
    .hero-banner p { animation-delay: 0.2s; }
    .hero-banner .btn { animation-delay: 0.4s; }

    /* Keyframes define the animation behavior */
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(25px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* Card hover effect */
    .question-card {
        transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
        border: none;
    }
    .question-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    }
</style>

<!-- Main Content Area -->
<div class="container mt-5">
    <!-- Welcome Jumbotron with new styles -->
    <div class="p-5 mb-5 rounded-3 hero-banner">
        <div class="container-fluid py-5">
            <h1 class="display-5 fw-bold">Welcome to Gen-Z Questify Program</h1>
            <p class="col-md-8 fs-4">Ask questions, share knowledge, and learn together!</p>
            <a href="ask.php" class="btn btn-light btn-lg">Ask a Question</a>
        </div>
    </div>

    <!-- Featured Questions Section -->
    <h4 class="mb-4">🔥 Featured Questions</h4>
    <div class="row mb-5">
        <?php foreach ($featured as $f): ?>
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card h-100 shadow-sm rounded-3 question-card">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title mb-3">
                            <a href="question.php?id=<?= $f['id'] ?>" class="text-dark text-decoration-none">
                                <?= htmlspecialchars($f['title']) ?>
                            </a>
                        </h5>
                        <div class="mt-auto text-muted small">
                            <span class="badge bg-primary rounded-pill"><?= $f['answer_count'] ?> Answers</span>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Recent Questions Section -->
    <h4 class="mb-4">🆕 Recent Questions</h4>
    <div class="row">
        <?php foreach ($recent as $r): ?>
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card h-100 shadow-sm rounded-3 question-card">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title mb-3">
                            <a href="question.php?id=<?= $r['id'] ?>" class="text-dark text-decoration-none">
                                <?= htmlspecialchars($r['title']) ?>
                            </a>
                        </h5>
                        <div class="mt-auto text-muted small">
                            <span>Posted on: <?= date('M d, Y', strtotime($r['created_at'])) ?></span>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php 
// Include the footer file.
include("includes/footer.php"); 
?>