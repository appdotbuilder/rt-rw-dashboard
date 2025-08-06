import { SVGAttributes } from 'react';

export default function AppLogoIcon(props: SVGAttributes<SVGElement>) {
    return (
        <svg {...props} viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path
                fillRule="evenodd"
                clipRule="evenodd"
                d="M19 10V8.5C19 7.119 17.881 6 16.5 6H14V4.5C14 3.119 12.881 2 11.5 2H4.5C3.119 2 2 3.119 2 4.5V17.5C2 18.881 3.119 20 4.5 20H7V21.5C7 22.881 8.119 24 9.5 24H19.5C20.881 24 22 22.881 22 21.5V12.5C22 11.119 20.881 10 19.5 10H19ZM4 4.5C4 4.224 4.224 4 4.5 4H11.5C11.776 4 12 4.224 12 4.5V10H9.5C8.119 10 7 11.119 7 12.5V18H4.5C4.224 18 4 17.776 4 17.5V4.5ZM9 12.5C9 12.224 9.224 12 9.5 12H19.5C19.776 12 20 12.224 20 12.5V21.5C20 21.776 19.776 22 19.5 22H9.5C9.224 22 9 21.776 9 21.5V12.5ZM14 8H16.5C17.776 8 18 8.224 18 8.5V10H14V8Z"
            />
        </svg>
    );
}