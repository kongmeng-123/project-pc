# ສ້າງ Node ສໍາລັບ Doubly Linked List
class Node:
    def __init__(self, value):
        self.back = None
        self.data = value
        self.next = None

# ຄລາສສຳລັບຈັດການ Linked List
class dLinkedList:
    def __init__(self):
        self.head = None

    # ເພີ່ມຂໍ້ມູນເຂົ້າໃນລາຍການທີ່ວ່າງ
    def InsToEmpList(self, d):
        if self.head is None:
            newNode = Node(d)
            self.head = newNode
        else:
            print("ລາຍການບໍ່ໄດ້ວ່າງ!")

    # 1. ເພີ່ມຂໍ້ມູນເຂົ້າດ້ານໜ້າ
    def InsertFront(self, d):
        newNode = Node(d)
        if self.head is None:
            self.head = newNode
            return
        newNode.next = self.head
        self.head.back = newNode
        self.head = newNode

    # 2. ເພີ່ມຂໍ້ມູນເຂົ້າດ້ານຫຼັງ
    def InsertTail(self, d):
        newNode = Node(d)
        if self.head is None:
            self.head = newNode
            return
        current = self.head
        while current.next is not None:
            current = current.next
        current.next = newNode
        newNode.back = current

    # 3. ເພີ່ມຂໍ້ມູນຕາມຕໍາແໜ່ງທີ່ຕ້ອງການ
    def insertAtPos(self, d, pos):
        if pos < 1:
            print("ຕໍາແໜ່ງຕ້ອງເລີ່ມຈາກ 1")
            return
        if pos == 1:
            self.InsertFront(d)
            return
        newNode = Node(d)
        current = self.head
        for i in range(1, pos - 1):
            if current is not None:
                current = current.next
        if current is None:
            print("ບໍ່ມີຕໍາແໜ່ງນີ້")
        else:
            newNode.next = current.next
            if current.next is not None:
                current.next.back = newNode
            current.next = newNode
            newNode.back = current

    # 4. ຄົ້ນຫາຂໍ້ມູນ
    def findNode(self, key):
        current = self.head
        pos = 1
        while current is not None:
            if current.data == key:
                print(f"ພົບຂໍ້ມູນ {key} ຢູ່ຕໍາແໜ່ງທີ: {pos}")
                return True
            current = current.next
            pos += 1
        print("ບໍ່ພົບຂໍ້ມູນ")
        return False

    # 5. ລຶບຂໍ້ມູນດ້ານໜ້າ
    def delBegin(self):
        if self.head is None:
            print("ລາຍການວ່າງເປົ່າ")
            return
        if self.head.next is None:
            self.head = None
            return
        self.head = self.head.next
        self.head.back = None
        print("ລຶບຂໍ້ມູນສຳເລັດ")

    # 6. ສະແດງຂໍ້ມູນທັງໝົດ
    def PrintList(self):
        if self.head is None:
            print("ລາຍການວ່າງເປົ່າ")
            return
        current = self.head
        print("ຂໍ້ມູນທີ່ມີ: ", end="")
        while current is not None:
            print(f"-> {current.data} ", end="")
            current = current.next
        print("\n")

# ສ່ວນເມນູການເຮັດວຽກ
def main():
    dLL = dLinkedList()
    
    while True:
        print("--- ເມນູການຈັດການ  ---")
        print("1. ເພີ່ມຂໍ້ມູນເຂົ້າດ້ານໜ້າ ")
        print("2. ເພີ່ມຂໍ້ມູນເຂົ້າດ້ານຫຼັງ ")
        print("3. ເພີ່ມຂໍ້ມູນຕາມຕໍາແໜ່ງ")
        print("4. ຄົ້ນຫາຂໍ້ມູນ")
        print("5. ລຶບຂໍ້ມູນດ້ານໜ້າ")
        print("6. ສະແດງຂໍ້ມູນ ")
        print("7. ອອກຈາກໂປຣແກຣມ ")
        
        choice = input("ເລືອກເມນູ (1-7): ")
        
        if choice == '1':
            val = int(input("ປ້ອນຂໍ້ມູນ: "))
            dLL.InsertFront(val)
        elif choice == '2':
            val = int(input("ປ້ອນຂໍ້ມູນ: "))
            dLL.InsertTail(val)
        elif choice == '3':
            val = int(input("ປ້ອນຂໍ້ມູນ: "))
            pos = int(input("ປ້ອນຕໍາແໜ່ງ: "))
            dLL.insertAtPos(val, pos)
        elif choice == '4':
            val = int(input("ປ້ອນຂໍ້ມູນທີ່ຕ້ອງການຄົ້ນຫາ: "))
            dLL.findNode(val)
        elif choice == '5':
            dLL.delBegin()
        elif choice == '6':
            dLL.PrintList()
        elif choice == '7':
            print("ກຳລັງອອກຈາກໂປຣແກຣມ...")
            break
        else:
            print("ກະລຸນາເລືອກເມນູໃຫ້ຖືກຕ້ອງ!")

if __name__ == "__main__":
    main()