import time
class Obj_stack:
    def __init__(self):
        self.stack = list()
        self.max_size = 5
    def add(self, item):
        if len(self.stack) < self.max_size:
            self.stack.append(item)
            print(f"you push '{item}' to stack success ")
        else:
            print("stack full can't add data in to stack ")
    def pop(self):
        if len(self.stack) != 0:
            pop_data = self.stack.pop()
            print(f"you pop '{pop_data}' out from stack success")
        else:
            print("can't pop without item")
    def display(self):
        print("Item in your stack are :", self.stack)

Stack_one = Obj_stack()

while True:
    print("==================")
    print("choise to manage stack")
    choise = input("1) add, 2) pop, 3) display, 0) exit : ")
    if choise == "0":
        break
    elif choise == "1":
        add_value = input("Enter data here : ")
        Stack_one.add(add_value)
        
    elif choise == "2":
        Stack_one.pop()
        
    elif choise == "3":
        Stack_one.display()
       
    else:
        print("something wrong, try enter 0-3")
    print("wait ...")
    time.sleep(2)


