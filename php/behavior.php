<?php include '../includes/header.php'; ?>

<header class="mb-5">
  <div class="container mt-5">

    <div class="d-flex justify-content-end">
      <div class="btn-group">
        <button class="btn btn-secondary btn-sm" data-bs-theme-value="dark">
          Dark
        </button>
      </div>

      <div class="btn-group">
        <button class="btn btn-light btn-sm" data-bs-theme-value="light">
          Light
        </button>
      </div>
    </div>

    <h1 class="mb-4">Animals</h1>

    <div class="row">

      <div class="col-md-4">
        <input
          type="text"
          class="form-control form-control-lg"
          placeholder="Search Animals"
        />
      </div>

      <div class="col-md-8 d-flex justify-content-end align-items-center">

        <ul class="nav">

          <li class="nav-item">
            <a href="#" class="nav-link">Adaptations</a>
          </li>

          <li class="nav-item">
            <a href="behavior.php" class="nav-link text-bg-primary rounded-3">
              Behavior
            </a>
          </li>

          <li class="nav-item">
            <a href="#" class="nav-link">Conservation</a>
          </li>

          <li class="nav-item">
            <a href="#" class="nav-link">Diversity</a>
          </li>

        </ul>

      </div>

    </div>

  </div>
</header>

<!-- Main Content -->
<main>

<div class="container text-center mt-5">

<h1 style="font-size:70px; font-weight:bold;">
I Love Animals
</h1>

</div>

</main>

<?php include '../includes/footer.php'; ?>