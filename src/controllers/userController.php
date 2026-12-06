<?php
require_once __DIR__ . '/../models/user.php';

class UserController
{
    public function index()
    {
        $requestUrl = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $requestMethod = $_SERVER['REQUEST_METHOD'];

        if ($requestMethod === 'POST' && $requestUrl === '/api/auth/signup') {
            $this->handleSignup();
        } else if ($requestMethod === 'POST' && $requestUrl === '/api/auth/login') {
            $this->handleLogin();
        } else if ($requestMethod === 'POST' && $requestUrl === '/api/auth/logout') {
            $this->logout();
        } else if ($requestMethod === 'POST' && $requestUrl === '/api/auth/friend-request') {
            $this->sendFriendRequest();
        } else if ($requestMethod === 'POST' && $requestUrl === '/api/auth/friend-request/accept') {
            $this->acceptFriendRequest();
        } else if ($requestMethod === 'POST' && $requestUrl === '/api/auth/friend-request/deny') {
            $this->denyFriendRequest();
        } else if ($requestMethod === 'POST' && $requestUrl === '/api/auth/friend-request/cancel') {
            $this->cancelFriendRequest();
        } else if ($requestMethod === 'POST' && $requestUrl === '/api/auth/friend-request/remove') {
            $this->removeFriend();
        } else if ($requestMethod === 'GET' && $requestUrl === '/api/auth/user') {
            $this->getUserById();
        } else if ($requestMethod === 'GET' && $requestUrl === '/api/auth/public/user/') {
            $this->getUserByUsername();
        } else if ($requestMethod === 'GET' && $requestUrl === '/api/auth/friend-requests') {
            $this->getFriendRequests();
        } else if ($requestMethod === 'DELETE' && $requestUrl === '/api/auth/user') {
            $this->deleteUser();
        }
    }

    private function handleSignup()
    {
        $body = json_decode(file_get_contents('php://input'), true);
        $username = $body['username'] ?? '';
        $password = $body['password'] ?? '';
        if (empty($username) || empty($password)) {
            $this->sendResponse(['error' => 'Username and password are required.'], 400);
        }
        if (User::getUserByUsername($username)) {
            $this->sendResponse(['error' => 'Username already exists.'], 400);
        }
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $result = User::createUser($username, $hashedPassword);
        if ($result) {
            $this->sendResponse(['message' => 'User created successfully!'], 201);
        } else {
            $this->sendResponse(['error' => 'Failed to create user.'], 500);
        }
    }

    private function handleLogin()
    {
        $body = json_decode(file_get_contents('php://input'), true);
        $username = $body['username'] ?? '';
        $password = $body['password'] ?? '';
        if (empty($username) || empty($password)) {
            $this->sendResponse(['error' => 'Username and password are required.'], 400);
        }
        $user = User::getUserByUsername($username);
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $this->sendResponse(['message' => 'Logged in sucessfully!'], 200);
        } else {
            $this->sendResponse(['error' => 'Username or password is incorrect.'], 401);
        }
    }

    private function getUserById()
    {
        $id = $_GET['id'] ?? '';
        if (empty($id)) {
            $this->sendResponse(['error' => 'User ID is required.'], 400);
        }
        $user = User::getUserById($id);
        if ($user) {
            $cleanUser = [
                'id' => $user['id'],
                'username' => $user['username']
            ];
            $this->sendResponse($cleanUser, 200);
        } else {
            $this->sendResponse(['error' => 'User not found.'], 404);
        }
    }

    private function getUserByUsername()
    {
        $username = $_GET['username'] ?? '';
        if (empty($username)) {
            $this->sendResponse(['error' => 'Username is required.'], 400);
        }
        $user = User::getUserByUsername($username);
        if (!$user) {
            $this->sendResponse(['error' => 'User not found.'], 404);
        }
        $cleanUser = [
            'id' => $user['id'],
            'username' => $user['username']
        ];
        $this->sendResponse($cleanUser, 200);
    }

    private function logout()
    {
        unset($_SESSION['user_id']);
        $this->sendResponse(['message' => 'Logged out sucessfully!'], 200);
    }

    private function deleteUser()
    {
        $id = $_SESSION['user_id'] ?? '';
        if (empty($id)) {
            $this->sendResponse(['error' => 'You are not logged in!'], 401);
        }
        $result = User::deleteUser($id);
        if ($result) {
            unset($_SESSION['user_id']);
            $this->sendResponse(['message' => 'Sucessfully deleted user!'], 200);
        } else {
            $this->sendResponse(['error' => 'Failed to delete user.'], 500);
        }
    }

    private function sendFriendRequest()
    {
        $body = json_decode(file_get_contents('php://input'), true);
        $user1Id = $_SESSION['user_id'] ?? '';
        if (empty($user1Id)) {
            $this->sendResponse(['error' => 'You are not logged in!'], 401);
        }
        $user2Username = $body['username'] ?? '';
        if (empty($user2Username)) {
            $this->sendResponse(['error' => 'Username is required.'], 400);
        }
        $user2 = User::getUserByUsername($user2Username);
        if (!$user2) {
            $this->sendResponse(['error' => 'User not found.'], 404);
        }
        $user2Id = $user2['id'];
        if ($user1Id == $user2Id) {
            $this->sendResponse(['error' => 'You cannot send a friend request to yourself.'], 400);
        }
        $existingRequest = User::getFriendRequest($user1Id, $user2Id);
        if ($existingRequest) {
            $this->sendResponse(['error' => 'Friend request already sent.'], 400);
        }
        $result = User::sendFriendRequest($user1Id, $user2Id);
        if ($result) {
            $this->sendResponse(['message' => 'Friend request sent successfully!'], 200);
        } else {
            $this->sendResponse(['error' => 'Failed to send friend request.'], 500);
        }
    }

    private function acceptFriendRequest()
    {
        $body = json_decode(file_get_contents('php://input'), true);
        $userId = $_SESSION['user_id'] ?? '';
        if (empty($userId)) {
            $this->sendResponse(['error' => 'You are not logged in!'], 401);
        }
        $friendRequestId = $body['friend_request_id'] ?? '';
        if (empty($friendRequestId)) {
            $this->sendResponse(['error' => 'Friend request ID is required.'], 400);
        }
        $friendRequest = User::getFriendRequestById($friendRequestId);
        if (!$friendRequest || ($friendRequest['user1Id'] != $userId && $friendRequest['user2Id'] != $userId)) {
            $this->sendResponse(['error' => 'Friend request not found.'], 404);
        }
        if ($friendRequest['accepted']) {
            $this->sendResponse(['error' => 'Friend request already accepted.'], 400);
        }
        if ($friendRequest['user2Id'] != $userId) {
            $this->sendResponse(['error' => 'You are not authorized to accept this friend request.'], 403);
        }
        $result = User::acceptFriendRequest($friendRequestId);
        if ($result) {
            $this->sendResponse(['message' => 'Friend request accepted successfully!'], 200);
        } else {
            $this->sendResponse(['error' => 'Failed to accept friend request.'], 500);
        }
    }

    private function denyFriendRequest()
    {
        $body = json_decode(file_get_contents('php://input'), true);
        $userId = $_SESSION['user_id'] ?? '';
        if (empty($userId)) {
            $this->sendResponse(['error' => 'You are not logged in!'], 401);
        }
        $friendRequestId = $body['friend_request_id'] ?? '';
        if (empty($friendRequestId)) {
            $this->sendResponse(['error' => 'Friend request ID is required.'], 400);
        }
        $friendRequest = User::getFriendRequestById($friendRequestId);
        if (!$friendRequest || ($friendRequest['user1Id'] != $userId && $friendRequest['user2Id'] != $userId)) {
            $this->sendResponse(['error' => 'Friend request not found.'], 404);
        }
        if ($friendRequest['accepted']) {
            $this->sendResponse(['error' => 'Friend request already accepted.'], 400);
        }
        if ($friendRequest['user2Id'] != $userId) {
            $this->sendResponse(['error' => 'You are not authorized to deny this friend request.'], 403);
        }
        $result = User::denyFriendRequest($friendRequestId);
        if ($result) {
            $this->sendResponse(['message' => 'Friend request denied successfully!'], 200);
        } else {
            $this->sendResponse(['error' => 'Failed to deny friend request.'], 500);
        }
    }

    private function getFriendRequests()
    {
        $userId = $_SESSION['user_id'] ?? '';
        if (empty($userId)) {
            $this->sendResponse(['error' => 'You are not logged in!'], 401);
        }
        $friendRequests = User::getFriendRequests($userId);
        $this->sendResponse($friendRequests, 200);
    }

    private function cancelFriendRequest()
    {
        $body = json_decode(file_get_contents('php://input'), true);
        $userId = $_SESSION['user_id'] ?? '';
        if (empty($userId)) {
            $this->sendResponse(['error' => 'You are not logged in!'], 401);
        }
        $friendRequestId = $body['friend_request_id'] ?? '';
        if (empty($friendRequestId)) {
            $this->sendResponse(['error' => 'Friend request ID is required.'], 400);
        }
        $friendRequest = User::getFriendRequestById($friendRequestId);
        if (!$friendRequest || ($friendRequest['user1Id'] != $userId && $friendRequest['user2Id'] != $userId)) {
            $this->sendResponse(['error' => 'Friend request not found.'], 404);
        }
        if ($friendRequest['accepted']) {
            $this->sendResponse(['error' => 'Friend request already accepted.'], 400);
        }
        if ($friendRequest['user1Id'] != $userId) {
            $this->sendResponse(['error' => "You can't cancel this friend request, please reject it instead."], 403);
        }
        $result = User::deleteFriendRequest($friendRequestId);
        if ($result) {
            $this->sendResponse(['message' => 'Friend request canceled successfully!'], 200);
        } else {
            $this->sendResponse(['error' => 'Failed to cancel friend request.'], 500);
        }
    }

    private function removeFriend()
    {
        $body = json_decode(file_get_contents('php://input'), true);
        $userId = $_SESSION['user_id'] ?? '';
        if (empty($userId)) {
            $this->sendResponse(['error' => 'You are not logged in!'], 401);
        }
        $friendRequestId = $body['friend_request_id'] ?? '';
        if (empty($friendRequestId)) {
            $this->sendResponse(['error' => 'Friend request ID is required.'], 400);
        }
        $friendRequest = User::getFriendRequestById($friendRequestId);
        if (!$friendRequest || ($friendRequest['user1Id'] != $userId && $friendRequest['user2Id'] != $userId)) {
            $this->sendResponse(['error' => 'Friend request not found.'], 404);
        }
        if (!$friendRequest['accepted']) {
            $this->sendResponse(['error' => 'Friend request not accepted yet.'], 400);
        }
        $result = User::deleteFriendRequest($friendRequestId);
        if ($result) {
            $this->sendResponse(['message' => 'Friend removed successfully!'], 200);
        } else {
            $this->sendResponse(['error' => 'Failed to remove friend.'], 500);
        }
    }

    private function sendResponse(mixed $data, int $statusCode)
    {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
}
