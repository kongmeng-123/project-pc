class Node:
    def __init__(self, key):
        self.data = key
        self.left = None
        self.right = None

# --- BASIC OPERATIONS ---

def insert(root, key):
    """Helper to build a BST by inserting nodes in the correct spot."""
    if root is None:
        return Node(key)
    
    if key < root.data:
        root.left = insert(root.left, key)
    else:
        root.right = insert(root.right, key)
    return root

def find_min(node):
    """Helper to find the smallest node (needed for deletion)"""
    current = node
    while current.left is not None:
        current = current.left
    return current

# --- YOUR REQUESTED FUNCTIONS ---

def delete_node(root, key):
    """Recursive function to 'pop' or remove a node."""
    if root is None:
        return root

    # Search phase
    if key < root.data:
        root.left = delete_node(root.left, key)
    elif key > root.data:
        root.right = delete_node(root.right, key)
    
    # Deletion phase
    else:
        # Case 1 & 2: No child or one child
        if root.left is None:
            return root.right
        elif root.right is None:
            return root.left

        # Case 3: Two children
        temp = find_min(root.right)
        root.data = temp.data
        root.right = delete_node(root.right, temp.data)

    return root

def find_max_depth(node):
    """Recursive function to find the height of the tree."""
    if node is None:
        return 0
    
    left_depth = find_max_depth(node.left)
    right_depth = find_max_depth(node.right)
    
    return max(left_depth, right_depth) + 1

def print_inorder(root):
    """Prints the tree from smallest to largest."""
    if root:
        print_inorder(root.left)
        print(root.data, end=" ")
        print_inorder(root.right)

# --- EXECUTION EXAMPLE ---

if __name__ == "__main__":
    # 1. Build the tree
    # Structure:
    #      50
    #     /  \
    #    30   70
    #   /  \
    #  20  40
    tree = Node(50)
    insert(tree, 30)
    insert(tree, 20)
    insert(tree, 40)
    insert(tree, 70)

    print("Original Tree (In-order):")
    print_inorder(tree)
    
    # 2. Find Depth
    print(f"\n\nMax Depth of Tree: {find_max_depth(tree)}")

    # 3. Delete a node (Pop 30)
    print("\nPopping node 30...")
    tree = delete_node(tree, 30)
    
    print("Tree after deleting 30:")
    print_inorder(tree)
    
    # 4. Find Depth again
    print(f"\n\nMax Depth after deletion: {find_max_depth(tree)}")