import time
import os

class Node:
    # ຕົວສ້າງ (Constructor) ສຳຫຼັບ Node
    def __init__(self, dat=None, nextNode=None):
        self.data = dat
        self.next = nextNode

class LinkedList:
    def __init__(self):
        self.head = None

    # ເມທອດສຳຫຼັບເພີ່ມຂໍ້ມູນເຂົ້າທາງທ້າຍ (Tail)

    def insertEnd(self, data):
        newNode = Node(data)
        if self.head:
            current = self.head
            while current.next:
                current = current.next
            current.next = newNode
        else:
            self.head = newNode

    # ເມທອດສຳຫຼັບເພີ່ມຂໍ້ມູນເຂົ້າທາງໜ້າ (Head)

    def insertHead(self, data):
        newNode = Node(data)
        newNode.next = self.head
        self.head = newNode

    # ເມທອດໃໝ່: ສຳຫຼັບເພີ່ມຂໍ້ມູນເຂົ້າໃນຕຳແໜ່ງໃດກໍ່ໄດ້ 
    def insertAt(self, data, position):
        newNode = Node(data)
        if position <= 1:
            self.insertHead(data)
            return
        
        current = self.head
        for i in range(1, position - 1):
            if current.next is not None:
                current = current.next
            else:
                break
        
        newNode.next = current.next
        current.next = newNode

    # ເມທອດໃໝ່: ສຳຫຼັບລຶບຂໍ້ມູນອອກຈາກ Linklist 
    def deleteNode(self, target):
        current = self.head
        # ກໍລະນີຂໍ້ມູນທີ່ຕ້ອງການລຶບຢູ່ຕຳແໜ່ງທຳອິດ
        if current is not None and current.data == target:
            self.head = current.next
            print(f"ລຶບຂໍ້ມູນ {target} ສຳເລັດແລ້ວ.")
            return

        # ຄົ້ນຫາຂໍ້ມູນທີ່ຕ້ອງການລຶບ
        prev = None
        while current is not None and current.data != target:
            prev = current
            current = current.next

        if current is None:
            print("ບໍ່ພົບຂໍ້ມູນທີ່ທ່ານຕ້ອງການລຶບ.")
        else:
            prev.next = current.next
            print(f"ລຶບຂໍ້ມູນ {target} ສຳເລັດແລ້ວ.")

    # ເມທອດສຳຫຼັບຄົ້ນຫາຂໍ້ມູນ [cite: 31]
    def findNode(self, target):
        current = self.head
        i = 1
        while current is not None:
            if current.data == target:
                print("ຄົ້ນຫາສຳເລັດໃນ Node [", i, "] ແລະ ຄ່າແມ່ນ", current.data)

                return
            current = current.next
            i += 1
        print("ບໍ່ມີຂໍ້ມູນທີ່ທ່ານຕ້ອງການຄົ້ນຫາໃນ Linklist")


    # ເມທອດສຳຫຼັບສະແດງຜົນຂໍ້ມູນທັງໝົດ

    def printLL(self):
        if self.head is None:
            print("Linklist ວ່າງເປົ່າ!")

        else:
            current = self.head
            while current:
                print("->", current.data, end=" ")

                current = current.next
            print()

def main():
    LL = LinkedList()
    while True:
        print("\n" + "="*30)
        print("ໂປຣແກຣມຈັດການ Link List")

        print("1. ເພີ່ມ Node ທາງທ້າຍ (Tail)")

        print("2. ເພີ່ມ Node ທາງໜ້າ (Front)")

        print("3. ເພີ່ມ Node ໃນຕຳແໜ່ງທີ່ຕ້ອງການ")
        print("4. ລຶບ Node ອອກຈາກ Linklist")
        print("5. ຄົ້ນຫາ Node")

        print("6. ສະແດງຂໍ້ມູນທັງໝົດໃນ Node")

        print("7. ອອກຈາກໂປຣແກຣມ")

        print("="*30)
        
        try:
            c = int(input("ເລືອກເມນູ: "))

            if c == 7:
                break
            
            if c == 1:
                d = int(input("ປ້ອນຂໍ້ມູນ: "))

                LL.insertEnd(d)
            elif c == 2:
                d = int(input("ປ້ອນຂໍ້ມູນ: "))

                LL.insertHead(d)
            elif c == 3:
                d = int(input("ປ້ອນຂໍ້ມູນ: "))
                pos = int(input("ປ້ອນຕຳແໜ່ງທີ່ຕ້ອງການແຊກ: "))
                LL.insertAt(d, pos)
            elif c == 4:
                tg = int(input("ປ້ອນຄ່າທີ່ຕ້ອງການລຶບ: "))
                LL.deleteNode(tg)
            elif c == 5:
                tg = int(input("ປ້ອນຂໍ້ມູນທີ່ຕ້ອງການຄົ້ນຫາ: "))

                LL.findNode(tg)
                time.sleep(2)
            elif c == 6:
                LL.printLL()

                time.sleep(3)
            else:
                print("ເມນູບໍ່ຖືກຕ້ອງ, ກະລຸນາລອງໃໝ່")

        except ValueError:
            print("ກະລຸນາປ້ອນຕົວເລກໃຫ້ຖືກຕ້ອງ.")

if __name__ == "__main__":
    main()