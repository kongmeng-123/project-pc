from queue import Queue as Q
import time
class Queue1:
    def __init__(self):
        self.queue1 = Q(maxsize= 5)
    def add(self, item):
        if self.queue1.full():
            print("queue is full")
        else:
            self.queue1.put(item)
            print("add this item : " , item)
    def pop_first(self):
        if self.queue1.empty():
            print("queue is empty !")
        else:
            item_pop = self.queue1.get()
            print("pop this item : " , item_pop)
    def display(self):
        item_in_Q = list(self.queue1.queue)
        print("item in queue: ", item_in_Q)
        print("lenght of queue is : ", len(item_in_Q))

queue1 = Queue1()
while True:
    print("=================")
    print("choice to manage queue ")
    print("0) exit")
    print("1) add item")
    print("2) pop item out stack")
    print("3) show item in queue")
    
    choise = int(input("Enter choise : "))
    if choise == 0:
        break
    elif choise == 1:
        item = input("Enter item : ")
        queue1.add(item)
    elif choise == 2:
        queue1.pop_first()
    elif choise == 3:
        queue1.display()
    else:
        print("something wrong please Enter 0-3")
    print("wait...")
    # print(time.localtime())
    time.sleep(2)
