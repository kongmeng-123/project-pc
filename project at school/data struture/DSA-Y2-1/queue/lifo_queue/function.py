from queue import Queue as LQ
import time
queue1 = LQ(maxsize= 5)

def add_item(nameQ, item):
    if nameQ.not_full:
       nameQ.put(item)
       print("add this item : ", item)
    else:
        print("queue full !")

def pop_item(nameQ):
    if nameQ.empty():
        print("queue is empty !")
    else:
        item_pop = nameQ.get()
        print("pop this item : ", item_pop)

def display(nameQ):
    print("item in queue : ", list(nameQ.queue))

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
        add_item(queue1,item)
    elif choise == 2:
        pop_item(queue1)
    elif choise == 3:
        display(queue1)
    else:
        print("something wrong please Enter 0-3")
    print("wait...")
    # print(time.localtime())
    time.sleep(2)


