# ຄລາດ Node
class Node:
    def __init__(self, dat=None, nextNode=None):
        self.data = dat
        self.next = nextNode


# ຄລາດ Linked List
class LinkedList:
    def __init__(self):
        self.head = None

    # ເພີ່ມໂນດທາງໜ້າ (Insert at head)
    def insert_head(self, data):
        newNode = Node(data)
        newNode.next = self.head
        self.head = newNode

    # ເພີ່ມໂນດທາງຫຼັງ (Insert at tail)
    def insert_tail(self, data):
        newNode = Node(data)
        if self.head:
            current = self.head
            while current.next:
                current = current.next
            current.next = newNode
        else:
            self.head = newNode
    
    #find node
    def find_node(self, data):
         current = self.head
         while current:
            if current.data == data:
                print(f"ຂໍ້ມູນທີ່ຕ້ອງການຊອກ {data}ມີໃນ node")
                
                return
         print("ບໍ່ພົບຂໍ້ມູນທີ່ຕ້ອງການຊອກ")

    # ລຶບໂນດຕາມຄ່າ (Delete node)
    def delete_node(self, data):
        current = self.head
        prev = None

        while current:
            if current.data == data:
                if prev is None:
                    self.head = current.next
                else:
                    prev.next = current.next
                print("ລຶບຂໍ້ມູນສຳເລັດ")
                return
            prev = current
            current = current.next

        print("ບໍ່ພົບຂໍ້ມູນທີ່ຕ້ອງການລຶບ")

    # ສະແດງຂໍ້ມູນທັງໝົດ
    def printLL(self):
        if not self.head:
            print("Linked List ວ່າງເປົ່າ")
            return

        current = self.head
        while current:
            print("->", current.data, end="")
            current = current.next
        print()


# ໂປຣແກຣມຫຼັກ
def main():
    LL = LinkedList()

    while True:
        print("\n====== ເມນູ ======")
        print("1. ເພີ່ມໂນດທາງໜ້າ (Insert at head)")
        print("2. ເພີ່ມໂນດທາງຫຼັງ (Insert at tail)")
        print("3. ສະແດງຂໍ້ມູນທັງໝົດ")
        print("4. ຄົ້ນຫາໂນດ")
        print("5. ລຶບໂນດ")
        print("6. ອອກຈາກໂປຣແກຣມ")

        choice = input("ເລືອກ (1-5): ")

        if choice == "1":
            data = int(input("ປ້ອນຄ່າ: "))
            LL.insert_head(data)

        elif choice == "2":
            data = int(input("ປ້ອນຄ່າ: "))
            LL.insert_tail(data)

        elif choice == "3":
            LL.printLL()

        elif choice == "4":
            data = int(input("ປ້ອນຄ່າທີ່ຕ້ອງການຄົ້ນຫາ: "))
            LL.find_node(data)

        elif choice == "5":
            data = int(input("ປ້ອນຄ່າທີ່ຕ້ອງການລຶບ: "))
            LL.delete_node(data)

        elif choice == "6":
            print("ອອກຈາກໂປຣແກຣມ")
            break

        else:
            print("ເລືອກຜິດ ກະລຸນາເລືອກໃໝ່")


if __name__ == "__main__":
    main()
