from queue import LifoQueue as LQ
import time
class Obj_stack:
    def __init__(self):
        self.stack = LQ(maxsize=5)
    def add(self, item):
        if self.stack.full():
            print("stack full")
        else:
            self.stack.put(item)
            print("add :", item)
    def pop(self):
        if self.stack.empty():
            print("stack empty")
        else:
            data = self.stack.get()
            print("pop : ",data)
    def display(self):
        data = list(self.stack.queue)
        print("stack data: ", data)

stack_One = Obj_stack()
while True:
    print("==================")
    print("choise to manage stack")
    choise = input("1) add, 2) pop, 3) display, 0) exit : ")
    if choise == "0":
        break
    elif choise == "1":
        add_value = input("Enter data here : ")
        stack_One.add(add_value)
        
    elif choise == "2":
        stack_One.pop()
       
    elif choise == "3":
        stack_One.display()
        
    else:
        print("something wrong, try enter 0-3")
    print("wait ...")
    time.sleep(2)


        
 