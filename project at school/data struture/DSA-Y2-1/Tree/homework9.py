# -*- coding: utf-8 -*-

class Node:
    def __init__(self, data):
        self.data = data
        self.left = None
        self.right = None

class BinaryTree:
    def __init__(self):
        self.root = None

    # Calculate the height of the tree
    def height(self, head):
        if head is None:
            return -1
        else:
            lheight = self.height(head.left) + 1
            rheight = self.height(head.right) + 1
            return max(lheight, rheight)

    # Calculate the balance factor
    def balFactor(self, head):
        if head is None:
            return 0
        lheight = self.height(head.left) + 1
        rheight = self.height(head.right) + 1
        return lheight - rheight

    # Check if any node in the subtree has a balance factor
    def check_bl(self, head):
        if head is None:
            return False
        x = self.check_bl(head.left)
        if self.balFactor(head) != 0:
            return True
        y = self.check_bl(head.right)
        return (x or y)

    # 1. Create binary tree with n nodes
    def creatBT(self, n):
        print(f"The tree will have {n} nodes")
        for i in range(1, n + 1):
            d = int(input(f"Enter the data {i}: "))
            self.insertEnd(d)

    # 2. Insert node at the end (using the logic provided in the doc)
    def insertEnd(self, data):
        temp = Node(data)
        if self.root is None:
            self.root = temp
        else:
            self.root = self.addNode(self.root, temp)

    def addNode(self, r, t):
        if r is None:
            return t
        
        bf = self.balFactor(r)
        
        if bf <= 0 and self.check_bl(r.right):
            r.right = self.addNode(r.right, t)
        elif bf == 0:
            r.left = self.addNode(r.left, t)
        elif bf >= 1 and self.check_bl(r.left):
            r.left = self.addNode(r.left, t)
        elif bf == -1:
            r.right = self.addNode(r.right, t)
        else:
            # Default placement if no balance rules met
            if r.left is None: r.left = t
            else: r.right = self.addNode(r.right, t)
        return r

    # 3. Display binary tree (Breadth-first)
    def PrintTree(self, head):
        h = self.height(head)
        if head is None:
            print("The binary tree is empty!")
        else:
            for i in range(1, h + 2):
                self.printLevel(head, i)
            print("")

    def printLevel(self, head, level):
        if head is None:
            return
        if level == 1:
            print(f"{head.data}", end=' ')
        elif level > 1:
            self.printLevel(head.left, level - 1)
            self.printLevel(head.right, level - 1)

    # 4. Preorder Traversal (Root, Left, Right)
    def preorder(self, head):
        if head:
            print(head.data, end=' ')
            self.preorder(head.left)
            self.preorder(head.right)

    # 5. Inorder Traversal (Left, Root, Right)
    def inorder(self, head):
        if head:
            self.inorder(head.left)
            print(head.data, end=' ')
            self.inorder(head.right)

    # 6. Postorder Traversal (Left, Right, Root)
    def postorder(self, head):
        if head:
            self.postorder(head.left)
            self.postorder(head.right)
            print(head.data, end=' ')

# --- Main Program Loop ---
tree = BinaryTree()

while True:
    print("\n--- Binary Tree Management Menu ---")
    print("1. Create binary tree")
    print("2. Insert node at the End")
    print("3. Display binary tree")
    print("4. Preorder Traversal")
    print("5. Inorder Traversal")
    print("6. Postorder Traversal")
    print("7. Breadth-first Traversal")
    print("8. Exit program")
    
    choice = input("Select an option (1-8): ")

    if choice == '1':
        n = int(input("Enter number of nodes to create: "))
        tree.creatBT(n)
    elif choice == '2':
        data = int(input("Enter data to insert: "))
        tree.insertEnd(data)
    elif choice == '3' or choice == '7':
        print("Tree Nodes:", end=' ')
        tree.PrintTree(tree.root)
    elif choice == '4':
        print("Preorder:", end=' ')
        tree.preorder(tree.root)
        print()
    elif choice == '5':
        print("Inorder:", end=' ')
        tree.inorder(tree.root)
        print()
    elif choice == '6':
        print("Postorder:", end=' ')
        tree.postorder(tree.root)
        print()
    elif choice == '8':
        print("Exiting program...")
        break
    else:
        print("Invalid choice, please try again.")