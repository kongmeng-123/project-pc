import {useReducer, useState} from "react";
import reducer from "../utils/reducer";

function Counter () {
    //   let count = 0; // variable ທຳມະດາ
    const [count, setCount] = useState(0);
    const [state, dispatch] = useReducer(reducer, { count: 0 });
    console.log({state})
    
    function add () {
        
        //   count += 1;
        setCount(count + 1);

        console.log(count);
    }

    return (
        <div>
            <p>ຈຳນວນ: {count}</p> {/* ສະເໝີເປັນ 0 */}
            <button onClick={add}>ເພີ່ມ</button>
            <>
                <button onClick={() => dispatch({ type: "increment" })}>+</button>
                <button onClick={() => dispatch({ type: "decrement" })}>-</button>
                <p>{state.count}</p>
            </>
            
        </div>
    );
}

export default Counter;
