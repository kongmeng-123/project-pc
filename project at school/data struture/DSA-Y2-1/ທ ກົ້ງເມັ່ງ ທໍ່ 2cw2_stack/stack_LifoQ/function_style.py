import time
from queue import LifoQueue as LQ
stack = LQ(maxsize= 5)

def stack_add(name_st, item):
    if name_st.full():
        print("Stack is full")
    else:
        name_st.put(item)
        print(f"Push: {item}")

def stack_pop(name_st):
    if name_st.empty():
        print("Stack is empty")
    else:
        item = name_st.get()
        print(f"Pop: {item}")

def stack_show(name_st):
    data = list(name_st.queue)  
    print("Stack =", data)
    print(f"Number of items: {len(data)}")

def display(name_st):
    print(f"data in stack are : {name_st}")

while True:
    print("===============")
    print("choice to manage stack")
    choice = input("1) add data, 2) pop data, 3) display stack, 0) exit : ")
    
    if choice == "0":
        break
    elif choice == "1":
        item = input("Enter value here : ")
        stack_add(stack, item)
        
    elif choice == "2":
        stack_pop(stack)
       
    elif choice == "3":
        stack_show(stack)
        
    else:
        print("something wrong try enter 0-3")
    print("wait ...")
    time.sleep(2)



