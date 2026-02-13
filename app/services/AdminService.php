<?php
namespace app\services;
use app\repositories\AdminRepository;
class AdminService {
  private $repo;
  public function __construct(AdminRepository $repo) { $this->repo = $repo; }

  public function unhashedIsAdmin($email, $pwd){
    return $this->repo->unhashedIsAdmin($email, $pwd);
  }
}
