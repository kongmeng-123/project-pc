from collections import deque
import time
queue1 = deque(maxlen= 3)


def add_item(nameQ, item):
    if len(nameQ) < queue1.maxlen:
        nameQ.append(item)
        print("add item : ", item)
    else:
        print("list full !")
def pop_item(nameQ):
    if len(nameQ) != 0:
        item_pop = nameQ.popleft()
        print("pop this item : ", item_pop)
    else:
        print("queue empty !")

def display(nameQ):
    print("item in queue : ", list(nameQ))
    print("lenght of queue is : ", len(nameQ))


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
