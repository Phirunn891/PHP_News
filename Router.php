<?php
// ── ROUTER ─────────────────────────────────────────────────────
// Maps the ?page= query param to the correct page file.
// Add new pages here as the project grows.

class Router {

  private array $routes = [];
  private string $default = 'home';

  public function register(string $page, string $file): void {
    $this->routes[$page] = $file;
  }

  public function setDefault(string $page): void {
    $this->default = $page;
  }

  public function dispatch(): string {
    $page = trim($_GET['page'] ?? $this->default);

    // Sanitise — allow only alphanumeric + hyphen/underscore
    $page = preg_replace('/[^a-z0-9_\-]/', '', strtolower($page));

    if (isset($this->routes[$page])) {
      return $this->routes[$page];
    }

    // Fallback to default
    return $this->routes[$this->default] ?? '';
  }
}
