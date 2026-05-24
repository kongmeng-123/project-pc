import {useEffect, useRef} from "react";

function FocusInput () {
    const inputRef: any = useRef(null);

    const handleFocus = () => {
        inputRef.current.focus();
    };

    useEffect(() => {
        handleFocus();
    }, []);

    return (
        <>
            <input ref={inputRef} />
            <button onClick={handleFocus}>Focus</button>
        </>
    );
}

export default FocusInput;
