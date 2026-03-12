<?php include 'includes/header.php'; ?>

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

      <!-- Search -->
      <div class="col-md-4">
        <input
          type="text"
          class="form-control form-control-lg"
          placeholder="Search Animals"
        />
      </div>

      <!-- Navigation -->
      <div class="col-md-8 d-flex justify-content-end align-items-center">

        <ul class="nav">

          <li class="nav-item">
            <a href="php/adaptations.php" class="nav-link">Adaptations</a>
          </li>

          <li class="nav-item">
            <a href="php/behavior.php" class="nav-link text-bg-primary rounded-3">
              Behavior
            </a>
          </li>

          <li class="nav-item">
            <a href="php/conservation.php" class="nav-link">Conservation</a>
          </li>

          <li class="nav-item">
            <a href="php/diversity.php" class="nav-link">Diversity</a>
          </li>

        </ul>

      </div>
    </div>
  </div>
</header>

<!-- Animal List -->
<main>
  <div class="container">

    <div class="row">

      <div class="col-md-4">
        <div class="card mb-3 text-center">
          <img src="pics/penguins.jpg" class="img-fluid rounded-circle picture-size">
        </div>
      </div>

      <div class="col-md-4">
        <div class="card mb-3 text-center">
          <img src="pics/puppies.webp" class="img-fluid rounded-circle picture-size">
        </div>
      </div>

      <div class="col-md-4">
        <div class="card mb-3 text-center">
          <img src="pics/cat.jpg" class="img-fluid rounded-circle picture-size">
        </div>
      </div>

    </div>

  </div>
</main>

<?php include 'includes/footer.php'; ?>