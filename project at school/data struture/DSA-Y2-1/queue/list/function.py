import time

queue1 = list()
maxsize = 5
 
def queue_add(name_q, item):
    global maxsize
    if len(name_q) < maxsize:
        name_q.append(item)
        print(f"add : {item}")
        print("success !")
    else:
        print("stack is full")
def queue_pop(name_q):
    if len(name_q) > 0:
        pop_item = name_q.pop(0)
        print(f"pop : {pop_item}")
        print("success !")
    else:
        print("queue is empty!")

def queue_show(name_q):
    print("item in queue are :", name_q)
    print("in queue have size : ", len(name_q))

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
        queue_add(queue1, item)
    elif choise == 2:
        queue_pop(queue1)
    elif choise == 3:
        queue_show(queue1)
    else:
        print("something wrong please Enter 0-3")
    print("wait...")
    # print(time.localtime())
    time.sleep(2)


    
