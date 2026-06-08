import java.util.*;
class stack
{
    int top;
    int maxSize;
    int[] S;

    stack(int size){
        maxSize=size;
        S=new int[maxSize];
        top=-1;
    }   
    boolean isFull(){
        if(top==maxSize-1){
            System.out.println("Stack Overflow");
            return true;
        }
        return false;
    }
    void push(int x){
        if(isFull()){
            return;
        }
        S[++top]=x;
        System.out.println(x+" pushed into stack");
}
void display(){
    if(top==-1){
        System.out.println("Stack is empty");
        return;
    }
    System.out.println("Stack elements are:");
    for(int i=top;i>=0;i--){
        System.out.println(S[i]+" ");
    }
    System.out.println();
}
}
public class Solution 
{
    public static void main(String[] args) {
        stack st=new stack(4);
        st.push(10);
        st.push(20);
        st.push(30);
        st.push(40);
        st.push(50);
        System.out.println("Stack if full: "+st.isFull());
        st.display();
    }
         int pop(){
            int data;
            if(top==-1){
                System.out.println("Stack Underflow");
                return -1;
            }
            data=S[top--];
            return data;
            System.out.println(data+" popped from stack ");
            st.pop();
            System.out.println(data+" popped from stack ");
            st.pop();
            System.out.println(data+" popped from stack ");
            st.pop();
            System.out.println(data+" popped from stack ");
            st.pop();
            System.out.println(data+" popped from stack "); 
            st.pop();

    }
}