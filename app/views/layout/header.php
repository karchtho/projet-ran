<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="<?= $description ?>">
  <title><?= $pageTitle ?? 'Loisirs&Co' ?></title>
  <link rel="stylesheet" href="/assets/css/main.css">
  <link rel="stylesheet" href="/assets/css/style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <link rel="shortcut icon" href="/assets/img/icons/favicon.png"   type="image/x-icon">
</head>

<body id="<?= $bodyId ?? '' ?>" class="">
  
  <header class="<?= $isAuthenticated ? '': 'center' ?>">
    <a href="/">
          <img src="/assets/img/logo/logo-loisirs-co-horizontal-petit.svg" alt="Logo Loisirs&Co">
    </a>
    <?php if ($isAuthenticated): ?>
      <nav class="<?= $isAuthenticated ? 'center': '' ?>">
        <ul>
          <li>
            <a href="/" class="cta cta-secondary nav-link <?php echo (isset($currentPage) && $currentPage === 'home') ? 'active' : ''; ?>">
              <i class="fa-solid fa-house"></i>
              <span>Dashboard</span>
            </a>
          </li>

          <li>
            <a href="/activites" class="cta cta-secondary nav-link <?php echo (isset($currentPage) && $currentPage === 'activites') ? 'active' : ''; ?>">
              <i class="fa-solid fa-bicycle"></i>
              <span>Activités</span>
            </a>
          </li>
          <?php if ($user['role'] === 'admin'):?>
          <li>
            <a href="/adherents" class="cta cta-secondary nav-link <?php echo (isset($currentPage) && $currentPage === 'adherents') ? 'active' : ''; ?>">
              <i class="fa-solid fa-users"></i>
              <span>Adhérents</span>
            </a>
          </li>
            <?php endif; ?>
          <li>
            <a href="/auth/logout" class="cta cta-danger">
              <i class="fa-solid fa-xmark"></i>
              <span>Déconnexion</span>
            </a>
          </li>
          
        </ul>
      </nav>
    <?php endif ?>
  </header>