<?php
namespace App\Services;

use ErrorException;
use App\Respositories\UserRepository;
use Fig\Http\Message\StatusCodeInterface;

class UserService
{
    public function __construct(private UserRepository $users) {}
    

    public function list()
    {
        return $this->users->all();
    }

    public function get(int $id)
    {
        $user = $this->users->find($id);
        if (!$user) throw new ErrorException('User not found', StatusCodeInterface::STATUS_NOT_FOUND);

        return $user;
    }

}