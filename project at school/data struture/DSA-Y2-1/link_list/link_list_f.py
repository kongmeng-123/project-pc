class Node:
    def __init__(self, value, nextNode = None):
        self.data = value
        self.next = nextNode

# firstNode = Node(3)
# print("%d" %firstNode.data)
class LinkedList:
    def __init__(self):
        self.head = None
    def insert(self, data):
        newNode = Node(data)
        if(self.head):
            current = self.head
            while(current.next):
                curent = current.next
            current.next = newNode
        else:
            self.head = newNode
    def printLL(self):
        current = self.head
        while(current):
            print('->%d'%current.data,end = " ")
            current = current.next

# LL = LinkedList()
# LL.head = Node(15)
# print("-> %d" %LL.head.data)

LL = LinkedList()
LL.insert(2)
LL.insert(3)
LL.insert(4)
LL.insert(5)
LL.insert(6)
LL.insert(7)
LL.insert(8)
LL.printLL()
