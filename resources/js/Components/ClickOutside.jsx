import React, { useEffect, useRef } from 'react';

export default function ClickOutside({ children, exceptionRef, onClick, className }) {
  const wrapperRef = useRef();

  useEffect(() => {
    function handleClickListener(event) {
      const clickedInside = exceptionRef
        ? wrapperRef.current?.contains(event.target) ||
          exceptionRef.current === event.target ||
          exceptionRef.current?.contains(event.target)
        : wrapperRef.current?.contains(event.target);

      if (!clickedInside) {
        onClick();
      }
    }

    document.addEventListener('mousedown', handleClickListener);

    return () => {
      document.removeEventListener('mousedown', handleClickListener);
    };
  }, [exceptionRef, onClick]);

  return (
    <div ref={wrapperRef} className={className}>
      {children}
    </div>
  );
}
