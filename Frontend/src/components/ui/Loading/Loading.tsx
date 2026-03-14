import React from "react";
import styles from "./Loading.module.css";

const Loading: React.FC = () => {
    return (
        <div className={styles.wrapper}>
            <div className={styles.spinner} />
        </div>
    );
};

export default Loading;