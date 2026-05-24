import time
stack = list()
stack_max = 10

def add_data(name_st, data):
    name_st.append(data)
    print(f"you add ' {data} ' to stack success ")

def pop_data(name_st):
    pop_value = name_st.pop()
    print(f"you pop ' {pop_value} ' from you stack success ")

def stack_ful(name_st, max):
    if len(name_st) == max:
        print("stack full can't add data in stack !")
        return True
    else:
        return False

def display(name_st):
    print(f"data in stack are : {name_st}")

while True:
    print("===============")
    print("choice to manage stack")
    choice = input("1) add data, 2) pop data, 3) display stack, 0) exit : ")
    if choice == "0":
        break
    elif choice == "1":
        if stack_ful(stack, stack_max):
            stack_ful
        else:
            add_value = input("Enter data here : ")
            add_data(stack, add_value)
        print("wait ...")
        time.sleep(2)
    elif choice == "2":
        if len(stack) != 0:
            pop_data(stack)
        else:
            print("Can't pop data because stack emty!")
        print("wait ...")
        time.sleep(2)
    elif choice == "3":
        display(stack)
        print("wait ...")
        time.sleep(2)
