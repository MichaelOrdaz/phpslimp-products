<?php
namespace App\Services;

use App\Dtos\UserData;
use App\Exceptions\CustomErrorException;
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
        if (!$user) throw new CustomErrorException('User not found', StatusCodeInterface::STATUS_NOT_FOUND);

        return $user;
    }

    public function create(UserData $data)
    {
        $id = $this->users->create($data->name, $data->email);

        return $this->get($id);
    }

}