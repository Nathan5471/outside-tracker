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
    $sql = "INSERT INTO friend_requests (user1_id, user2_id) VALUES (?, ?)";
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
    $sql = "SELECT * FROM friend_requests WHERE (user1_id = ? AND user2_id = ?) OR (user1_id = ? AND user2_id = ?)";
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
    $sql = "SELECT * FROM friend_requests WHERE id = ?";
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
    $sql = "SELECT * FROM friend_requests WHERE user1_id = ? or user2_id = ?";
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
    $sql = "UPDATE friend_requests SET accept = 1 WHERE id = ?"; // Apparently MySQL lets you use 1 as true
    $stmt = $db->prepare($sql);
    $stmt->bind_param("i", $friendRequestId);
    $result = $stmt->execute();
    $stmt->close();
    $db->close();
    return $result;
  }

  public static function denyFriendRequest(int $friendRequestId)
  {
    $db = getDatabaseConnection();
    if (!$db) {
      return null;
    }
    $sql = "DELETE FROM friend_requests WHERE id = ?";
    $stmt = $db->prepare($sql);
    $stmt->bind_param("i", $friendRequestId);
    $result = $stmt->execute();
    $stmt->close();
    $db->close();
    return $result;
  }

  public static function deleteFriendRequest(int $friendRequestId)
  {
    $db = getDatabaseConnection();
    if (!$db) {
      return null;
    }
    $sql = "DELETE FROM friend_requests WHERE id = ?";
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
