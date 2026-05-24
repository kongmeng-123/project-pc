

function reducer(state: any, action :any) {
  switch (action.type) {
    case "increment":
      return { count: state.count + 10 }
    case "decrement":
      return { count: state.count - 1 }
    default:
      return state
  }
}

export default reducer