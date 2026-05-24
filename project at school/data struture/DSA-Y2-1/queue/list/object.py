import time
class queue:
    def __init__(self):
        self.queue1 = []
        self.max_size = 10

    def add(self,item):
        if self.max_size > len(self.queue1):
            self.queue1.append(item)
            print("add this item : ",item)
        else:
            print("queue full!")

    def pop_first(self):
        if len(self.queue1) != 0:
            item_pop =  self.queue1.pop(0)
            print("pop this item : ",item_pop)
        else:
            print("queue empty !")
    
    def display(self):
        print("item in queue",self.queue1)
        print("lenght : ", len(self.queue1))

queue1 = queue()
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



        
