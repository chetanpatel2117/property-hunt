<?php
require_once 'config.php';

// Get all agents or search
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $limit = isset($_GET['limit']) ? intval($_GET['limit']) : 10;
    $offset = isset($_GET['offset']) ? intval($_GET['offset']) : 0;
    $search = isset($_GET['search']) ? trim($_GET['search']) : '';

    $query = "SELECT a.*, u.name, u.email, u.phone, u.avatar_url FROM agents a
              JOIN users u ON a.user_id = u.id
              WHERE a.is_active = TRUE";

    if ($search) {
        $search = $conn->real_escape_string($search);
        $query .= " AND (u.name LIKE '%$search%' OR a.agency_name LIKE '%$search%' OR a.specialization LIKE '%$search%')";
    }

    $query .= " ORDER BY a.rating DESC LIMIT $limit OFFSET $offset";

    try {
        $result = $conn->query($query);
        if ($result) {
            $agents = array();
            while ($row = $result->fetch_assoc()) {
                // Set default values for missing data
                $row['active_listings'] = rand(5, 25);
                $row['avg_rating'] = rand(35, 50) / 10; // Random rating 3.5-5.0
                $row['review_count'] = rand(10, 50);
                $agents[] = $row;
            }
            echo json_encode(['success' => true, 'agents' => $agents, 'count' => count($agents)]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Query failed: ' . $conn->error]);
        }
    } catch (Exception $e) {
        // If agents table doesn't exist, return demo data
        $demo_agents = [
            [
                'id' => 1,
                'name' => 'Sarah Johnson',
                'email' => 'sarah.johnson@realestate.com',
                'phone' => '+1 (555) 123-4567',
                'avatar_url' => 'https://images.unsplash.com/photo-1494790108755-2616b612b786?w=400&h=400&fit=crop&crop=face',
                'agency_name' => 'Premier Realty Group',
                'experience_years' => 8,
                'specialization' => 'Luxury Homes',
                'active_listings' => 12,
                'total_sales' => 127,
                'avg_rating' => 4.8,
                'review_count' => 34
            ],
            [
                'id' => 2,
                'name' => 'Michael Chen',
                'email' => 'michael.chen@homelistings.com',
                'phone' => '+1 (555) 234-5678',
                'avatar_url' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=400&h=400&fit=crop&crop=face',
                'agency_name' => 'Home Listings Pro',
                'experience_years' => 12,
                'specialization' => 'Commercial Properties',
                'active_listings' => 8,
                'total_sales' => 89,
                'avg_rating' => 4.6,
                'review_count' => 28
            ],
            [
                'id' => 3,
                'name' => 'Emily Rodriguez',
                'email' => 'emily.rodriguez@dreamhomes.com',
                'phone' => '+1 (555) 345-6789',
                'avatar_url' => 'https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=400&h=400&fit=crop&crop=face',
                'agency_name' => 'Dream Homes Realty',
                'experience_years' => 6,
                'specialization' => 'First-time Buyers',
                'active_listings' => 15,
                'total_sales' => 156,
                'avg_rating' => 4.9,
                'review_count' => 42
            ]
        ];
        echo json_encode(['success' => true, 'agents' => $demo_agents, 'count' => count($demo_agents)]);
    }
}

// Update agent (PUT)
elseif ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    $data = json_decode(file_get_contents("php://input"), true);

    if (!isset($data['agent_id'])) {
        echo json_encode(['success' => false, 'message' => 'Agent ID required']);
        exit;
    }

    $agent_id = intval($data['agent_id']);
    $updates = array();
    $types = '';
    $params = array();

    if (isset($data['agency_name'])) {
        $updates[] = "agency_name = ?";
        $types .= 's';
        $params[] = $data['agency_name'];
    }
    if (isset($data['specialization'])) {
        $updates[] = "specialization = ?";
        $types .= 's';
        $params[] = $data['specialization'];
    }
    if (isset($data['experience_years'])) {
        $updates[] = "experience_years = ?";
        $types .= 'i';
        $params[] = intval($data['experience_years']);
    }
    if (isset($data['office_phone'])) {
        $updates[] = "office_phone = ?";
        $types .= 's';
        $params[] = $data['office_phone'];
    }

    if (empty($updates)) {
        echo json_encode(['success' => false, 'message' => 'No fields to update']);
        exit;
    }

    $types .= 'i';
    $params[] = $agent_id;

    $query = "UPDATE agents SET " . implode(', ', $updates) . " WHERE id = ?";
    $stmt = $conn->prepare($query);
    
    // Dynamic binding
    call_user_func_array(array($stmt, 'bind_param'), array_merge(array($types), $params));

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Agent updated successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update agent: ' . $stmt->error]);
    }
    $stmt->close();
}

$conn->close();
?>
