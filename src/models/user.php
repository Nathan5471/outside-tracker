<?php
require_once __DIR__ . '/../../config/database.php';

class User
{
  public static function createUser(string $username, string $password)
  {
    $db = getDatabaseConnection();
    if (!$db) {
      return null;
    }

    $sql = "INSERT INTO users (username, password) VALUES (?, ?)";
    $stmt = $db->prepare($sql);
    $stmt->bind_param("ss", $username, $password);
    $result = $stmt->execute();
    $stmt->close();
    $db->close();
    return $result;
  }

  public static function getUserById(int $id)
  {
    $db = getDatabaseConnection();
    if (!$db) {
      return null;
    }
    $sql = "SELECT * FROM users WHERE id = ?";
    $stmt = $db->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $stmt->close();
    $db->close();
    return $result->fetch_assoc();
  }

  public static function getUserByUsername(string $username)
  {
    $db = getDatabaseConnection();
    if (!$db) {
      return null;
    }
    $sql = "SELECT * FROM users WHERE username = ?";
    $stmt = $db->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $stmt->close();
    $db->close();
    return $result->fetch_assoc();
  }

  public static function sendFriendRequest(int $user1Id, int $user2Id)
  {
    $db = getDatabaseConnection();
    if (!$db) {
      return null;
    }
    $sql = "INSERT INTO friends (user1Id, user2Id) VALUES (?, ?)";
    $stmt = $db->prepare($sql);
    $stmt->bind_param("ii", $user1Id, $user2Id);
    $result = $stmt->execute();
    $stmt->close();
    $db->close();
    return $result;
  }

  public static function getFriendRequest(int $user1Id, int $user2Id)
  {
    $db = getDatabaseConnection();
    if (!$db) {
      return null;
    }
    $sql = "SELECT * FROM friends WHERE (user1Id = ? AND user2Id = ?) OR (user1Id = ? AND user2Id = ?)";
    $stmt = $db->prepare($sql);
    $stmt->bind_param("iiii", $user1Id, $user2Id, $user2Id, $user1Id);
    $stmt->execute();
    $result = $stmt->get_result();
    $stmt->close();
    $db->close();
    return $result->fetch_assoc();
  }

  public static function getFriendRequestById(int $friendRequestId)
  {
    $db = getDatabaseConnection();
    if (!$db) {
      return null;
    }
    $sql = "SELECT * FROM friends WHERE id = ?";
    $stmt = $db->prepare($sql);
    $stmt->bind_param("i", $friendRequestId);
    $stmt->execute();
    $result = $stmt->get_result();
    $stmt->close();
    $db->close();
    return $result->fetch_assoc();
  }

  public static function getFriendRequests(int $userId)
  {
    $db = getDatabaseConnection();
    if (!$db) {
      return null;
    }
    $sql = "SELECT * FROM friends WHERE user1Id = ? or user2Id = ?";
    $stmt = $db->prepare($sql);
    $stmt->bind_param("ii", $userId, $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    $stmt->close();
    $db->close();
    return $result->fetch_all(MYSQLI_ASSOC);
  }

  public static function acceptFriendRequest(int $friendRequestId)
  {
    $db = getDatabaseConnection();
    if (!$db) {
      return null;
    }
    $sql = "UPDATE friends SET accepted = 1 WHERE id = ?"; // Apparently MySQL lets you use 1 as true
    $stmt = $db->prepare($sql);
    $stmt->bind_param("i", $friendRequestId);
    $result = $stmt->execute();
    $stmt->close();
    $db->close();
    return $result;
  }

  public static function declineFriendRequest(int $friendRequestId)
  {
    $db = getDatabaseConnection();
    if (!$db) {
      return null;
    }
    $sql = "DELETE FROM friends WHERE id = ?";
    $stmt = $db->prepare($sql);
    $stmt->bind_param("i", $friendRequestId);
    $result = $stmt->execute();
    $stmt->close();
    $db->close();
    return $result;
  }

  public static function searchUsers(string $searchTerm)
  {
    $db = getDatabaseConnection();
    if (!$db) {
      return null;
    }
    $searchTerm = "%" . $searchTerm . "%";
    $sql = "SELECT * FROM users WHERE username LIKE ?";
    $stmt = $db->prepare($sql);
    $stmt->bind_param("s", $searchTerm);
    $stmt->execute();
    $result = $stmt->get_result();
    $stmt->close();
    $db->close();
    return $result->fetch_all(MYSQLI_ASSOC);
  }

  public static function deleteFriendRequest(int $friendRequestId)
  {
    $db = getDatabaseConnection();
    if (!$db) {
      return null;
    }
    $sql = "DELETE FROM friends WHERE id = ?";
    $stmt = $db->prepare($sql);
    $stmt->bind_param("i", $friendRequestId);
    $result = $stmt->execute();
    $stmt->close();
    $db->close();
    return $result;
  }

  public static function deleteUser(int $id)
  {
    $db = getDatabaseConnection();
    if (!$db) {
      return null;
    }
    $sql = "DELETE FROM users WHERE id = ?";
    $stmt = $db->prepare($sql);
    $stmt->bind_param("i", $id);
    $result = $stmt->execute();
    $stmt->close();
    $db->close();
    return $result;
  }
}
